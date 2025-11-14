<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\CourseSection;
use App\Models\Student;
use App\Models\StudentTermRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * @OA\Tag(name="Grades", description="Grade management endpoints")
 */
class GradeController extends Controller
{
    /**
     * Get grades for a student
     */
    public function studentGrades(Request $request, Student $student)
    {
        $termId = $request->get('term_id');

        $query = Enrollment::where('student_id', $student->id)
            ->with(['courseSection.course', 'term']);

        if ($termId) {
            $query->where('term_id', $termId);
        }

        $enrollments = $query->get();

        return response()->json([
            'student' => $student->load('user', 'program'),
            'enrollments' => $enrollments,
            'cumulative_gpa' => $student->cumulative_gpa,
            'total_credits_earned' => $student->total_credits_earned,
        ]);
    }

    /**
     * Get grades for a course section (faculty view)
     */
    public function courseSectionGrades(CourseSection $courseSection)
    {
        $enrollments = Enrollment::where('course_section_id', $courseSection->id)
            ->where('status', 'enrolled')
            ->with(['student.user'])
            ->get();

        return response()->json([
            'course_section' => $courseSection->load(['course', 'faculty.user', 'term']),
            'enrollments' => $enrollments
        ]);
    }

    /**
     * Enter or update grade
     */
    public function enterGrade(Request $request, Enrollment $enrollment)
    {
        $validated = $request->validate([
            'grade' => 'required|numeric|min:0|max:100',
        ]);

        $user = $request->user();

        // Check if user is faculty for this course section
        if ($user->faculty && $enrollment->courseSection->faculty_id !== $user->faculty->id) {
            // Allow if user has admin permission
            if (!$user->can('edit grades')) {
                return response()->json([
                    'message' => 'You are not authorized to enter grades for this course'
                ], 403);
            }
        }

        // Assign grade
        $enrollment->assignGrade($validated['grade'], $user->id);

        // Mark as completed
        if ($enrollment->status === 'enrolled') {
            $enrollment->status = 'completed';
            $enrollment->save();
        }

        return response()->json([
            'message' => 'Grade entered successfully',
            'enrollment' => $enrollment->load('gradeHistory')
        ]);
    }

    /**
     * Batch enter grades for a course section
     */
    public function batchEnterGrades(Request $request, CourseSection $courseSection)
    {
        $validated = $request->validate([
            'grades' => 'required|array',
            'grades.*.enrollment_id' => 'required|exists:enrollments,id',
            'grades.*.grade' => 'required|numeric|min:0|max:100',
        ]);

        $user = $request->user();

        // Check authorization
        if ($user->faculty && $courseSection->faculty_id !== $user->faculty->id) {
            if (!$user->can('edit grades')) {
                return response()->json([
                    'message' => 'You are not authorized to enter grades for this course'
                ], 403);
            }
        }

        $results = [];

        DB::transaction(function () use ($validated, $user, $courseSection, &$results) {
            foreach ($validated['grades'] as $gradeData) {
                $enrollment = Enrollment::find($gradeData['enrollment_id']);
                
                // Verify enrollment belongs to this course section
                if ($enrollment->course_section_id !== $courseSection->id) {
                    $results[] = [
                        'enrollment_id' => $enrollment->id,
                        'success' => false,
                        'message' => 'Enrollment does not belong to this course section'
                    ];
                    continue;
                }

                $enrollment->assignGrade($gradeData['grade'], $user->id);
                
                if ($enrollment->status === 'enrolled') {
                    $enrollment->status = 'completed';
                    $enrollment->save();
                }

                $results[] = [
                    'enrollment_id' => $enrollment->id,
                    'success' => true,
                    'letter_grade' => $enrollment->letter_grade,
                    'grade_points' => $enrollment->grade_points,
                ];
            }
        });

        return response()->json([
            'message' => 'Grades processed',
            'results' => $results
        ]);
    }

    /**
     * Calculate and update student GPA
     */
    public function calculateGPA(Student $student, Request $request)
    {
        $termId = $request->get('term_id');

        DB::transaction(function () use ($student, $termId) {
            // Calculate cumulative GPA
            $cumulativeGpa = $student->calculateGPA();
            
            // Calculate credits
            $completedEnrollments = $student->enrollments()
                ->where('status', 'completed')
                ->with('courseSection.course')
                ->get();

            $totalCreditsEarned = 0;
            $totalCreditsAttempted = 0;

            foreach ($completedEnrollments as $enrollment) {
                $credits = $enrollment->courseSection->course->credits;
                $totalCreditsAttempted += $credits;
                
                // Credits earned only if passing grade (D or better)
                if ($enrollment->grade_points >= 1.0) {
                    $totalCreditsEarned += $credits;
                }
            }

            // Update student record
            $student->update([
                'cumulative_gpa' => $cumulativeGpa,
                'total_credits_earned' => $totalCreditsEarned,
                'total_credits_attempted' => $totalCreditsAttempted,
            ]);

            // Calculate term GPA if term_id provided
            if ($termId) {
                $this->calculateTermGPA($student, $termId);
            }
        });

        return response()->json([
            'message' => 'GPA calculated successfully',
            'student' => $student->fresh()->load('user', 'program')
        ]);
    }

    /**
     * Calculate term GPA
     */
    private function calculateTermGPA(Student $student, $termId)
    {
        $termEnrollments = Enrollment::where('student_id', $student->id)
            ->where('term_id', $termId)
            ->where('status', 'completed')
            ->whereNotNull('grade_points')
            ->with('courseSection.course')
            ->get();

        if ($termEnrollments->isEmpty()) {
            return;
        }

        $totalPoints = 0;
        $totalCredits = 0;
        $creditsEarned = 0;
        $creditsAttempted = 0;

        foreach ($termEnrollments as $enrollment) {
            $credits = $enrollment->courseSection->course->credits;
            $totalPoints += $enrollment->grade_points * $credits;
            $totalCredits += $credits;
            $creditsAttempted += $credits;
            
            if ($enrollment->grade_points >= 1.0) {
                $creditsEarned += $credits;
            }
        }

        $termGpa = $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : 0.00;

        StudentTermRecord::updateOrCreate(
            [
                'student_id' => $student->id,
                'term_id' => $termId,
            ],
            [
                'term_gpa' => $termGpa,
                'term_credits_earned' => $creditsEarned,
                'term_credits_attempted' => $creditsAttempted,
            ]
        );
    }

    /**
     * Get grade history for an enrollment
     */
    public function gradeHistory(Enrollment $enrollment)
    {
        $history = $enrollment->gradeHistory()
            ->with('enteredBy')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'enrollment' => $enrollment->load(['student.user', 'courseSection.course']),
            'grade_history' => $history
        ]);
    }
}

