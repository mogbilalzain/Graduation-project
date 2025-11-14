<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\CourseEnrollmentRequest;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\Term;
use App\Models\Waitlist;
use App\Services\CourseRegistrationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Phase 7: Course Registration Controller
 * Handles student course enrollment and management
 */
class RegistrationController extends Controller
{
    protected $registrationService;

    public function __construct(CourseRegistrationService $registrationService)
    {
        $this->registrationService = $registrationService;
    }

    /**
     * Display available courses for registration
     */
    public function index(Request $request)
    {
        $student = auth()->user()->student;
        $currentTerm = Term::where('is_active', true)->first();

        if (!$currentTerm) {
            return view('student.registration.no-term');
        }

        // Check registration window
        if (!$currentTerm->isRegistrationOpen()) {
            return view('student.registration.closed', compact('currentTerm'));
        }

        // Check if student can register
        if (!$student->canRegister()) {
            return view('student.registration.restricted', compact('student'));
        }

        // Get current enrollments
        $currentEnrollments = $student->currentEnrollments()->with('courseSection.course')->get();
        $currentCredits = $currentEnrollments->sum(function ($enrollment) {
            return $enrollment->courseSection->course->credits;
        });

        // Calculate max allowed credits
        $maxCredits = $student->getMaxAllowedCredits();
        $remainingCredits = $maxCredits - $currentCredits;

        // Get available course sections for student's program
        $query = CourseSection::where('term_id', $currentTerm->id)
            ->where('status', 'open')
            ->with(['course', 'instructor.user', 'schedules', 'term'])
            ->whereHas('course', function ($q) use ($student) {
                $q->where('department_id', $student->program->department_id)
                  ->where('status', 'active');
            });

        // Filters
        if ($request->filled('level')) {
            $query->whereHas('course', function ($q) use ($request) {
                $q->where('level', $request->level);
            });
        }

        if ($request->filled('type')) {
            $query->whereHas('course', function ($q) use ($request) {
                $q->where('type', $request->type);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('course', function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name_ar', 'like', "%{$search}%")
                  ->orWhere('name_en', 'like', "%{$search}%");
            });
        }

        if ($request->filled('day')) {
            $query->whereHas('schedules', function ($q) use ($request) {
                $q->where('day_of_week', $request->day);
            });
        }

        // Sort
        $sortBy = $request->get('sort', 'code');
        if ($sortBy === 'code') {
            $query->whereHas('course', function ($q) {
                $q->orderBy('code');
            });
        } elseif ($sortBy === 'credits') {
            $query->whereHas('course', function ($q) {
                $q->orderBy('credits', 'desc');
            });
        } elseif ($sortBy === 'availability') {
            $query->orderByRaw('(max_capacity - current_enrollment) desc');
        }

        $sections = $query->paginate(20)->withQueryString();

        // Enrich sections with enrollment status for this student
        foreach ($sections as $section) {
            $section->student_enrollment = $student->enrollments()
                ->where('course_section_id', $section->id)
                ->whereIn('status', ['registered', 'completed'])
                ->first();

            $section->can_enroll = $this->registrationService->canEnroll($student->id, $section->id);
            $section->prerequisites_met = $this->registrationService->checkPrerequisites($student->id, $section->course_id);
            $section->has_time_conflict = $this->registrationService->checkTimeConflict($student->id, $section->id);
            $section->seats_available = $section->max_capacity - $section->current_enrollment;
            
            // Check waitlist
            $section->on_waitlist = Waitlist::where('student_id', $student->id)
                ->where('course_section_id', $section->id)
                ->where('status', 'waiting')
                ->exists();
        }

        return view('student.registration.index', compact(
            'student',
            'currentTerm',
            'sections',
            'currentEnrollments',
            'currentCredits',
            'maxCredits',
            'remainingCredits'
        ));
    }

    /**
     * Enroll in a course section
     */
    public function enroll(CourseEnrollmentRequest $request, $sectionId)
    {
        $student = auth()->user()->student;

        try {
            DB::beginTransaction();

            $result = $this->registrationService->enroll($student->id, $sectionId);

            if ($result['success']) {
                DB::commit();

                // Log activity
                activity()
                    ->performedOn($result['enrollment'])
                    ->causedBy(auth()->user())
                    ->log('course_enrolled');

                return redirect()->route('student.registration.index')
                    ->with('success', $result['message']);
            } else {
                DB::rollBack();
                return back()->with('error', $result['message']);
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', __('ui.enrollment_error') . ': ' . $e->getMessage());
        }
    }

    /**
     * Drop a course
     */
    public function drop(Request $request, $enrollmentId)
    {
        $student = auth()->user()->student;
        $enrollment = Enrollment::findOrFail($enrollmentId);

        // Verify ownership
        if ($enrollment->student_id !== $student->id) {
            return back()->with('error', __('ui.unauthorized_action'));
        }

        // Verify can drop (within add/drop period)
        $currentTerm = Term::where('is_active', true)->first();
        if (!$currentTerm || !$currentTerm->isAddDropOpen()) {
            return back()->with('error', __('ui.add_drop_period_closed'));
        }

        try {
            DB::beginTransaction();

            $result = $this->registrationService->drop($enrollment->id, $request->reason);

            if ($result['success']) {
                DB::commit();

                // Log activity
                activity()
                    ->performedOn($enrollment)
                    ->causedBy(auth()->user())
                    ->withProperties(['reason' => $request->reason])
                    ->log('course_dropped');

                return redirect()->route('student.registration.my-courses')
                    ->with('success', $result['message']);
            } else {
                DB::rollBack();
                return back()->with('error', $result['message']);
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', __('ui.drop_error') . ': ' . $e->getMessage());
        }
    }

    /**
     * Join waitlist for a full course
     */
    public function joinWaitlist(Request $request, $sectionId)
    {
        $student = auth()->user()->student;
        $section = CourseSection::findOrFail($sectionId);

        // Verify course is full
        if ($section->current_enrollment < $section->max_capacity) {
            return back()->with('error', __('ui.course_has_seats'));
        }

        // Verify not already on waitlist
        $existingWaitlist = Waitlist::where('student_id', $student->id)
            ->where('course_section_id', $sectionId)
            ->whereIn('status', ['waiting', 'notified'])
            ->first();

        if ($existingWaitlist) {
            return back()->with('warning', __('ui.already_on_waitlist'));
        }

        try {
            // Get next position
            $position = Waitlist::where('course_section_id', $sectionId)
                ->where('status', 'waiting')
                ->max('position') + 1;

            Waitlist::create([
                'student_id' => $student->id,
                'course_section_id' => $sectionId,
                'position' => $position,
                'status' => 'waiting',
            ]);

            // Log activity
            activity()
                ->performedOn($section)
                ->causedBy(auth()->user())
                ->withProperties(['position' => $position])
                ->log('waitlist_joined');

            return back()->with('success', __('ui.joined_waitlist_position', ['position' => $position]));

        } catch (\Exception $e) {
            return back()->with('error', __('ui.waitlist_error'));
        }
    }

    /**
     * Leave waitlist
     */
    public function leaveWaitlist($waitlistId)
    {
        $student = auth()->user()->student;
        $waitlist = Waitlist::findOrFail($waitlistId);

        // Verify ownership
        if ($waitlist->student_id !== $student->id) {
            return back()->with('error', __('ui.unauthorized_action'));
        }

        try {
            $waitlist->update(['status' => 'cancelled']);

            // Reorder remaining waitlist
            Waitlist::where('course_section_id', $waitlist->course_section_id)
                ->where('status', 'waiting')
                ->where('position', '>', $waitlist->position)
                ->decrement('position');

            return back()->with('success', __('ui.left_waitlist'));

        } catch (\Exception $e) {
            return back()->with('error', __('ui.waitlist_error'));
        }
    }

    /**
     * Check prerequisites for a course
     */
    public function checkPrerequisites($sectionId)
    {
        $student = auth()->user()->student;
        $section = CourseSection::with('course.prerequisites')->findOrFail($sectionId);

        $result = $this->registrationService->checkPrerequisites($student->id, $section->course_id);

        return response()->json([
            'met' => $result,
            'prerequisites' => $section->course->prerequisites,
            'completed' => $student->completedEnrollments()
                ->whereHas('courseSection', function ($q) use ($section) {
                    $q->whereIn('course_id', $section->course->prerequisites->pluck('id'));
                })
                ->with('courseSection.course')
                ->get(),
        ]);
    }

    /**
     * My current enrollments
     */
    public function myEnrollments()
    {
        $student = auth()->user()->student;
        $currentTerm = Term::where('is_active', true)->first();

        $enrollments = $student->currentEnrollments()
            ->with(['courseSection.course', 'courseSection.instructor.user', 'courseSection.schedules'])
            ->get();

        $totalCredits = $enrollments->sum(function ($enrollment) {
            return $enrollment->courseSection->course->credits;
        });

        // Get waitlists
        $waitlists = Waitlist::where('student_id', $student->id)
            ->whereIn('status', ['waiting', 'notified'])
            ->with(['courseSection.course'])
            ->get();

        return view('student.registration.my-courses', compact(
            'student',
            'currentTerm',
            'enrollments',
            'totalCredits',
            'waitlists'
        ));
    }
}
