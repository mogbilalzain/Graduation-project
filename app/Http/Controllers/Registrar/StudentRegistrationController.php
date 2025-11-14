<?php

namespace App\Http\Controllers\Registrar;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Term;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * TASK-017: Registrar Registration Management
 * Allows registrar to manage student registrations with override capabilities
 */
class StudentRegistrationController extends Controller
{
    /**
     * Display student search and list
     */
    public function index(Request $request): View
    {
        $query = Student::query()->with(['user', 'program']);

        // Search by student ID, name, or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('student_id', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by program
        if ($request->filled('program')) {
            $query->where('program_id', $request->program);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $students = $query->paginate(20);

        return view('registrar.registrations.index', compact('students'));
    }

    /**
     * View specific student's registration
     */
    public function show(Student $student, Request $request): View
    {
        // Get term
        $term = null;
        if ($request->filled('term')) {
            $term = Term::find($request->term);
        }
        
        if (!$term) {
            $term = Term::where('is_active', true)->first();
        }

        // Get student's enrollments
        $enrollments = Enrollment::where('student_id', $student->id)
            ->whereHas('courseSection', function($q) use ($term) {
                $q->where('term_id', $term->id);
            })
            ->with(['courseSection.course', 'courseSection.faculty'])
            ->get();

        // Get available course sections for adding
        $availableSections = CourseSection::where('term_id', $term->id)
            ->where('is_active', true)
            ->with('course')
            ->get();

        $totalCredits = $enrollments->sum(function($enrollment) {
            return $enrollment->courseSection->course->credits;
        });

        // Get audit logs for this student's registrations
        $auditLogs = AuditLog::where('model_type', Enrollment::class)
            ->whereIn('model_id', $enrollments->pluck('id'))
            ->with('user')
            ->latest()
            ->take(20)
            ->get();

        return view('registrar.registrations.show', compact(
            'student',
            'enrollments',
            'availableSections',
            'totalCredits',
            'term',
            'auditLogs'
        ));
    }

    /**
     * Force add a student to a course (with override)
     */
    public function forceAdd(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'course_section_id' => ['required', 'exists:course_sections,id'],
            'override_type' => ['required', 'in:capacity,prerequisite,credit_limit,time_conflict,registration_window'],
            'reason' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        $section = CourseSection::findOrFail($validated['course_section_id']);

        // Check if already enrolled
        $existing = Enrollment::where('student_id', $student->id)
            ->where('course_section_id', $section->id)
            ->whereIn('status', ['enrolled', 'completed'])
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Student is already enrolled in this course.');
        }

        DB::transaction(function() use ($student, $section, $validated) {
            // Create enrollment
            $enrollment = Enrollment::create([
                'student_id' => $student->id,
                'course_section_id' => $section->id,
                'enrollment_date' => now(),
                'status' => 'enrolled',
            ]);

            // Update capacity (even if over limit)
            $section->increment('enrolled_count');

            // Log the override
            $this->logOverride($enrollment, 'force_add', $validated['override_type'], $validated['reason']);
        });

        return redirect()->back()->with('success', 'Student successfully added to course with override.');
    }

    /**
     * Force drop a student from a course
     */
    public function forceDrop(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        // Verify the enrollment belongs to the intended student
        $student = Student::findOrFail($enrollment->student_id);
        
        DB::transaction(function() use ($enrollment, $validated) {
            $section = $enrollment->courseSection;
            
            $enrollment->update([
                'status' => 'dropped',
                'dropped_at' => now(),
            ]);

            $section->decrement('enrolled_count');

            // Log the action
            $this->logOverride($enrollment, 'force_drop', 'administrative', $validated['reason']);
        });

        return redirect()->back()->with('success', 'Student dropped from course.');
    }

    /**
     * Update enrollment grade/status
     */
    public function updateEnrollment(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:enrolled,dropped,withdrawn,completed,failed,passed'],
            'midterm_grade' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'final_grade' => ['nullable', 'numeric', 'min:0', 'max:4'],
            'reason' => ['required_if:status,dropped,withdrawn', 'string', 'max:500'],
        ]);

        $oldData = $enrollment->toArray();

        $enrollment->update([
            'status' => $validated['status'],
            'midterm_grade' => $validated['midterm_grade'] ?? null,
            'final_grade' => $validated['final_grade'] ?? null,
        ]);

        // Log the change
        $this->logOverride($enrollment, 'update_enrollment', 'grade_or_status_change', 
            $validated['reason'] ?? 'Status/grade updated by registrar');

        return redirect()->back()->with('success', 'Enrollment updated successfully.');
    }

    /**
     * Log override action to audit log
     */
    private function logOverride(Enrollment $enrollment, string $action, string $overrideType, string $reason): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => Enrollment::class,
            'model_id' => $enrollment->id,
            'changes' => json_encode([
                'student_id' => $enrollment->student_id,
                'course_section_id' => $enrollment->course_section_id,
                'override_type' => $overrideType,
                'reason' => $reason,
                'registrar_id' => Auth::id(),
            ]),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * View audit log for registrations
     */
    public function auditLog(Request $request): View
    {
        $query = AuditLog::where('model_type', Enrollment::class)
            ->with(['user']);

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // Filter by registrar
        if ($request->filled('registrar')) {
            $query->where('user_id', $request->registrar);
        }

        $logs = $query->latest()->paginate(50);

        return view('registrar.registrations.audit-log', compact('logs'));
    }
}

