<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\Term;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use League\Csv\Reader;
use League\Csv\Writer;

/**
 * TASK-018: Instructor Grade Entry System
 * Allows instructors to view their courses and enter/update student grades
 */
class GradeEntryController extends Controller
{
    /**
     * Display instructor's assigned courses
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        
        // Get terms for filter
        $terms = Term::orderBy('year', 'desc')->orderBy('type', 'desc')->get();
        
        // Get selected term or active term
        $selectedTerm = null;
        if ($request->filled('term')) {
            $selectedTerm = Term::find($request->term);
        }
        if (!$selectedTerm) {
            $selectedTerm = Term::where('is_active', true)->first();
        }

        // Get instructor's assigned course sections
        $query = CourseSection::with(['course', 'term'])
            ->withCount('enrollments');

        // Filter by instructor
        if ($user->hasRole('faculty')) {
            $query->where('faculty_id', $user->id);
        }

        // Filter by term
        if ($selectedTerm) {
            $query->where('term_id', $selectedTerm->id);
        }

        $courseSections = $query->latest()->paginate(15);

        return view('instructor.grades.index', compact('courseSections', 'terms', 'selectedTerm'));
    }

    /**
     * Show grade entry form for a specific course section
     */
    public function show(CourseSection $section): View
    {
        // Verify instructor has permission
        $this->authorize('manageGrades', $section);

        $section->load(['course', 'term', 'faculty']);
        
        // Get all enrollments with student info
        $enrollments = Enrollment::where('course_section_id', $section->id)
            ->whereIn('status', ['enrolled', 'completed', 'passed', 'failed'])
            ->with(['student.user'])
            ->orderBy('student_id')
            ->get();

        // Check if grades are locked
        $gradesLocked = $this->areGradesLocked($section);

        return view('instructor.grades.show', compact('section', 'enrollments', 'gradesLocked'));
    }

    /**
     * Update a single student's grade
     */
    public function updateGrade(Request $request, Enrollment $enrollment): RedirectResponse
    {
        // Verify instructor has permission
        $this->authorize('manageGrades', $enrollment->courseSection);

        // Check if grades are locked
        if ($this->areGradesLocked($enrollment->courseSection)) {
            return redirect()->back()->with('error', __('Grades are locked for this course.'));
        }

        $validated = $request->validate([
            'midterm_grade' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'final_grade' => ['nullable', 'numeric', 'min:0', 'max:4'],
            'status' => ['nullable', 'in:enrolled,completed,passed,failed'],
        ]);

        $oldData = [
            'midterm_grade' => $enrollment->midterm_grade,
            'final_grade' => $enrollment->final_grade,
            'status' => $enrollment->status,
        ];

        $enrollment->update($validated);

        // Log the change
        $this->logGradeChange($enrollment, $oldData, $validated);

        return redirect()->back()->with('success', __('Grade updated successfully.'));
    }

    /**
     * Bulk update grades for all students in a section
     */
    public function bulkUpdate(Request $request, CourseSection $section): RedirectResponse
    {
        // Verify instructor has permission
        $this->authorize('manageGrades', $section);

        // Check if grades are locked
        if ($this->areGradesLocked($section)) {
            return redirect()->back()->with('error', __('Grades are locked for this course.'));
        }

        $validated = $request->validate([
            'grades' => ['required', 'array'],
            'grades.*.enrollment_id' => ['required', 'exists:enrollments,id'],
            'grades.*.midterm_grade' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'grades.*.final_grade' => ['nullable', 'numeric', 'min:0', 'max:4'],
        ]);

        DB::transaction(function() use ($validated) {
            foreach ($validated['grades'] as $gradeData) {
                $enrollment = Enrollment::find($gradeData['enrollment_id']);
                
                $oldData = [
                    'midterm_grade' => $enrollment->midterm_grade,
                    'final_grade' => $enrollment->final_grade,
                ];

                $enrollment->update([
                    'midterm_grade' => $gradeData['midterm_grade'] ?? null,
                    'final_grade' => $gradeData['final_grade'] ?? null,
                ]);

                $this->logGradeChange($enrollment, $oldData, $gradeData);
            }
        });

        return redirect()->back()->with('success', __('Grades updated successfully.'));
    }

    /**
     * Import grades from CSV file
     */
    public function importCsv(Request $request, CourseSection $section): RedirectResponse
    {
        // Verify instructor has permission
        $this->authorize('manageGrades', $section);

        // Check if grades are locked
        if ($this->areGradesLocked($section)) {
            return redirect()->back()->with('error', __('Grades are locked for this course.'));
        }

        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        try {
            $csv = Reader::createFromPath($request->file('csv_file')->getRealPath(), 'r');
            $csv->setHeaderOffset(0);
            
            $records = $csv->getRecords();
            $updated = 0;
            $errors = [];

            DB::transaction(function() use ($records, $section, &$updated, &$errors) {
                foreach ($records as $index => $record) {
                    // Expected columns: student_id, midterm_grade, final_grade
                    if (!isset($record['student_id'])) {
                        $errors[] = "Row " . ($index + 2) . ": Missing student_id";
                        continue;
                    }

                    $enrollment = Enrollment::where('course_section_id', $section->id)
                        ->whereHas('student', function($q) use ($record) {
                            $q->where('student_id', $record['student_id']);
                        })
                        ->first();

                    if (!$enrollment) {
                        $errors[] = "Row " . ($index + 2) . ": Student {$record['student_id']} not found in this section";
                        continue;
                    }

                    $oldData = [
                        'midterm_grade' => $enrollment->midterm_grade,
                        'final_grade' => $enrollment->final_grade,
                    ];

                    $newData = [
                        'midterm_grade' => isset($record['midterm_grade']) && $record['midterm_grade'] !== '' 
                            ? (float) $record['midterm_grade'] 
                            : null,
                        'final_grade' => isset($record['final_grade']) && $record['final_grade'] !== '' 
                            ? (float) $record['final_grade'] 
                            : null,
                    ];

                    $enrollment->update($newData);
                    $this->logGradeChange($enrollment, $oldData, $newData);
                    $updated++;
                }
            });

            if ($updated > 0) {
                $message = __('Successfully imported grades for :count students.', ['count' => $updated]);
                if (!empty($errors)) {
                    $message .= ' ' . __('Errors: :count', ['count' => count($errors)]);
                }
                return redirect()->back()->with('success', $message);
            } else {
                return redirect()->back()->with('error', __('No grades were imported. Errors: ') . implode(', ', $errors));
            }

        } catch (\Exception $e) {
            return redirect()->back()->with('error', __('Failed to import CSV: ') . $e->getMessage());
        }
    }

    /**
     * Export grades to CSV
     */
    public function exportCsv(CourseSection $section)
    {
        // Verify instructor has permission
        $this->authorize('manageGrades', $section);

        $enrollments = Enrollment::where('course_section_id', $section->id)
            ->with(['student.user'])
            ->orderBy('student_id')
            ->get();

        $csv = Writer::createFromString('');
        
        // Header
        $csv->insertOne(['student_id', 'student_name', 'email', 'midterm_grade', 'final_grade', 'status']);
        
        // Data
        foreach ($enrollments as $enrollment) {
            $csv->insertOne([
                $enrollment->student->student_id,
                $enrollment->student->full_name,
                $enrollment->student->user->email,
                $enrollment->midterm_grade ?? '',
                $enrollment->final_grade ?? '',
                $enrollment->status,
            ]);
        }

        $filename = 'grades_' . $section->course->code . '_' . $section->section_number . '_' . now()->format('Y-m-d') . '.csv';

        return response($csv->toString(), 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Download CSV template for grade import
     */
    public function downloadTemplate(CourseSection $section)
    {
        // Verify instructor has permission
        $this->authorize('manageGrades', $section);

        $enrollments = Enrollment::where('course_section_id', $section->id)
            ->with(['student.user'])
            ->orderBy('student_id')
            ->get();

        $csv = Writer::createFromString('');
        
        // Header
        $csv->insertOne(['student_id', 'student_name', 'midterm_grade', 'final_grade']);
        
        // Pre-fill with student IDs
        foreach ($enrollments as $enrollment) {
            $csv->insertOne([
                $enrollment->student->student_id,
                $enrollment->student->full_name,
                '',  // Empty for instructor to fill
                '',  // Empty for instructor to fill
            ]);
        }

        $filename = 'grade_template_' . $section->course->code . '_' . $section->section_number . '.csv';

        return response($csv->toString(), 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Lock/unlock grades for a course section
     */
    public function toggleLock(CourseSection $section): RedirectResponse
    {
        // Only admin can lock/unlock grades
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized action.');
        }

        $section->update([
            'grades_locked' => !$section->grades_locked,
        ]);

        $status = $section->grades_locked ? 'locked' : 'unlocked';
        
        // Log the action
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'grades_' . $status,
            'model_type' => CourseSection::class,
            'model_id' => $section->id,
            'changes' => json_encode(['grades_locked' => $section->grades_locked]),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect()->back()->with('success', __('Grades have been :status.', ['status' => $status]));
    }

    /**
     * Check if grades are locked for a course section
     */
    private function areGradesLocked(CourseSection $section): bool
    {
        // Check if grades_locked field exists and is true
        return $section->grades_locked ?? false;
    }

    /**
     * Log grade changes to audit log
     */
    private function logGradeChange(Enrollment $enrollment, array $oldData, array $newData): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'grade_updated',
            'model_type' => Enrollment::class,
            'model_id' => $enrollment->id,
            'changes' => json_encode([
                'student_id' => $enrollment->student_id,
                'course_section_id' => $enrollment->course_section_id,
                'old' => $oldData,
                'new' => $newData,
            ]),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}

