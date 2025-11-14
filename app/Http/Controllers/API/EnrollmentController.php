<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\CourseSection;
use App\Models\Student;
use App\Models\Term;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * @OA\Tag(name="Enrollments", description="Course enrollment/registration endpoints")
 */
class EnrollmentController extends Controller
{
    /**
     * Get enrollments (with filters)
     */
    public function index(Request $request)
    {
        $query = Enrollment::with(['student.user', 'courseSection.course', 'term']);

        // Filter by student
        if ($request->has('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        // Filter by term
        if ($request->has('term_id')) {
            $query->where('term_id', $request->term_id);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $enrollments = $query->paginate($request->get('per_page', 15));

        return response()->json($enrollments);
    }

    /**
     * Enroll student in a course section (with validations)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_section_id' => 'required|exists:course_sections,id',
            'term_id' => 'required|exists:terms,id',
        ]);

        $student = Student::findOrFail($validated['student_id']);
        $courseSection = CourseSection::with('course.prerequisites')->findOrFail($validated['course_section_id']);
        $term = Term::findOrFail($validated['term_id']);

        // Validation 1: Check if registration is open
        if (!$term->isRegistrationOpen()) {
            return response()->json([
                'message' => 'Registration period is not currently open'
            ], 400);
        }

        // Validation 2: Check student eligibility
        if (!$student->canRegister()) {
            return response()->json([
                'message' => 'Student is not eligible for registration. Check GPA and status.'
            ], 400);
        }

        // Validation 3: Check section capacity
        if (!$courseSection->hasCapacity()) {
            return response()->json([
                'message' => 'Course section is full'
            ], 400);
        }

        // Validation 4: Check if already enrolled
        $existingEnrollment = Enrollment::where('student_id', $student->id)
            ->where('course_section_id', $courseSection->id)
            ->whereIn('status', ['enrolled', 'completed'])
            ->first();

        if ($existingEnrollment) {
            return response()->json([
                'message' => 'Student is already enrolled in this course section'
            ], 400);
        }

        // Validation 5: Check credit limit for term
        $termCredits = Enrollment::where('student_id', $student->id)
            ->where('term_id', $term->id)
            ->where('status', 'enrolled')
            ->get()
            ->sum(function ($enrollment) {
                return $enrollment->courseSection->course->credits;
            });

        $maxCredits = config('app.max_credits_per_term', 18);
        if (($termCredits + $courseSection->course->credits) > $maxCredits) {
            return response()->json([
                'message' => "Exceeds maximum credits per term ({$maxCredits})",
                'current_credits' => $termCredits,
                'course_credits' => $courseSection->course->credits,
            ], 400);
        }

        // Validation 6: Check prerequisites
        $course = $courseSection->course;
        if ($course->prerequisites->isNotEmpty()) {
            $prerequisitesMet = $this->checkPrerequisites($student, $course);
            
            if (!$prerequisitesMet['met']) {
                return response()->json([
                    'message' => 'Prerequisites not met',
                    'missing_prerequisites' => $prerequisitesMet['missing']
                ], 400);
            }
        }

        // Create enrollment
        $enrollment = DB::transaction(function () use ($validated, $courseSection) {
            $enrollment = Enrollment::create([
                'student_id' => $validated['student_id'],
                'course_section_id' => $validated['course_section_id'],
                'term_id' => $validated['term_id'],
                'status' => 'enrolled',
                'enrollment_date' => now(),
            ]);

            // Increment enrolled count
            $courseSection->incrementEnrollment();

            return $enrollment;
        });

        return response()->json($enrollment->load(['courseSection.course', 'term']), 201);
    }

    /**
     * Drop a course (within add/drop period)
     */
    public function drop(Enrollment $enrollment)
    {
        if ($enrollment->status !== 'enrolled') {
            return response()->json([
                'message' => 'Can only drop courses with enrolled status'
            ], 400);
        }

        $term = $enrollment->term;
        
        if (!$term->canAddDrop()) {
            return response()->json([
                'message' => 'Add/drop deadline has passed'
            ], 400);
        }

        DB::transaction(function () use ($enrollment) {
            $enrollment->status = 'dropped';
            $enrollment->drop_date = now();
            $enrollment->save();

            // Decrement enrolled count
            $enrollment->courseSection->decrementEnrollment();
        });

        return response()->json([
            'message' => 'Course dropped successfully',
            'enrollment' => $enrollment
        ]);
    }

    /**
     * Withdraw from a course (after add/drop period)
     */
    public function withdraw(Enrollment $enrollment)
    {
        if ($enrollment->status !== 'enrolled') {
            return response()->json([
                'message' => 'Can only withdraw from courses with enrolled status'
            ], 400);
        }

        $term = $enrollment->term;
        
        if ($term->canAddDrop()) {
            return response()->json([
                'message' => 'Use drop endpoint during add/drop period'
            ], 400);
        }

        DB::transaction(function () use ($enrollment) {
            $enrollment->status = 'withdrawn';
            $enrollment->letter_grade = 'W';
            $enrollment->save();

            // Decrement enrolled count
            $enrollment->courseSection->decrementEnrollment();
        });

        return response()->json([
            'message' => 'Withdrawn from course successfully',
            'enrollment' => $enrollment
        ]);
    }

    /**
     * Show enrollment details
     */
    public function show(Enrollment $enrollment)
    {
        return response()->json($enrollment->load([
            'student.user',
            'courseSection.course.prerequisites',
            'courseSection.faculty.user',
            'term'
        ]));
    }

    /**
     * Helper: Check if prerequisites are met
     */
    private function checkPrerequisites(Student $student, $course)
    {
        $result = ['met' => true, 'missing' => []];

        foreach ($course->prerequisites as $prerequisite) {
            $completed = Enrollment::where('student_id', $student->id)
                ->where('status', 'completed')
                ->whereHas('courseSection', function ($query) use ($prerequisite) {
                    $query->where('course_id', $prerequisite->id);
                })
                ->where('grade_points', '>=', $prerequisite->pivot->min_grade)
                ->exists();

            if (!$completed) {
                $result['met'] = false;
                $result['missing'][] = [
                    'course' => $prerequisite->name,
                    'code' => $prerequisite->code,
                    'min_grade' => $prerequisite->pivot->min_grade,
                ];
            }
        }

        return $result;
    }

    /**
     * Get available course sections for enrollment
     */
    public function availableSections(Request $request)
    {
        $termId = $request->get('term_id');
        $studentId = $request->get('student_id');

        if (!$termId) {
            return response()->json(['message' => 'term_id is required'], 400);
        }

        $query = CourseSection::with(['course.department', 'faculty.user', 'term'])
            ->where('term_id', $termId)
            ->where('is_active', true)
            ->whereRaw('enrolled_count < capacity');

        // If student_id provided, filter out already enrolled courses
        if ($studentId) {
            $enrolledSectionIds = Enrollment::where('student_id', $studentId)
                ->where('term_id', $termId)
                ->whereIn('status', ['enrolled', 'completed'])
                ->pluck('course_section_id');

            $query->whereNotIn('id', $enrolledSectionIds);
        }

        $sections = $query->get();

        return response()->json($sections);
    }
}

