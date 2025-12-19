<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Program;
use App\Models\Term;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * Display a listing of students
     */
    public function index(Request $request): View
    {
        $query = Student::with(['user', 'program', 'admissionTerm'])
            ->orderBy('created_at', 'desc');

        // Search by name, student ID, or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by program
        if ($request->filled('program_id')) {
            $query->where('program_id', $request->program_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by academic standing
        if ($request->filled('academic_standing')) {
            $query->where('academic_standing', $request->academic_standing);
        }

        // Filter by admission year
        if ($request->filled('admission_year')) {
            $query->where('admission_year', $request->admission_year);
        }

        $students = $query->paginate(20);

        // Get filter options
        $programs = Program::orderBy('name')->get();
        $admissionYears = Student::distinct()->orderBy('admission_year', 'desc')->pluck('admission_year');

        // Get statistics
        $stats = [
            'total' => Student::count(),
            'active' => Student::where('status', 'active')->count(),
            'graduated' => Student::where('status', 'graduated')->count(),
            'suspended' => Student::where('status', 'suspended')->count(),
            'withdrawn' => Student::where('status', 'withdrawn')->count(),
        ];

        return view('admin.students.index', compact(
            'students',
            'programs',
            'admissionYears',
            'stats'
        ));
    }

    /**
     * Display the specified student
     */
    public function show(Student $student): View
    {
        $student->load([
            'user',
            'program',
            'admissionTerm',
            'enrollments.courseSection.course',
            'enrollments.courseSection.term',
            'termRecords.term',
        ]);

        // Get enrollment statistics
        $enrollmentStats = [
            'total_courses' => $student->enrollments()->count(),
            'completed_courses' => $student->enrollments()->where('status', 'completed')->count(),
            'current_courses' => $student->enrollments()->where('status', 'registered')->count(),
            'dropped_courses' => $student->enrollments()->where('status', 'dropped')->count(),
        ];

        return view('admin.students.show', compact('student', 'enrollmentStats'));
    }

    /**
     * Show the form for editing the specified student
     */
    public function edit(Student $student): View
    {
        $student->load(['user', 'program']);
        $programs = Program::orderBy('name')->get();
        $terms = Term::orderBy('year', 'desc')->orderBy('type', 'desc')->get();

        return view('admin.students.edit', compact('student', 'programs', 'terms'));
    }

    /**
     * Update the specified student in storage
     */
    public function update(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'program_id' => 'required|exists:programs,id',
            'status' => 'required|in:active,graduated,suspended,withdrawn',
            'academic_standing' => 'required|in:good_standing,deans_list,probation,acceptable,suspension',
            'current_semester' => 'required|integer|min:1|max:12',
            'cumulative_gpa' => 'required|numeric|min:0|max:4',
            'total_credits_earned' => 'required|integer|min:0',
            'total_credits_attempted' => 'required|integer|min:0',
            'national_id' => 'nullable|string|max:50',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'emergency_contact_relationship' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Update student
        $student->update($validated);

        // Update user name if provided
        if ($request->filled('full_name') && $student->user) {
            $student->user->update(['name' => $validated['full_name']]);
        }

        return redirect()->route('admin.students.show', $student)
            ->with('success', 'تم تحديث بيانات الطالب بنجاح');
    }

    /**
     * Update student status
     */
    public function updateStatus(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:active,graduated,suspended,withdrawn',
            'reason' => 'nullable|string|max:500',
        ]);

        $oldStatus = $student->status;
        $student->update(['status' => $validated['status']]);

        // Log the status change (could add to audit log)
        
        return redirect()->back()
            ->with('success', "تم تغيير حالة الطالب من '{$oldStatus}' إلى '{$validated['status']}'");
    }

    /**
     * Reset student password
     */
    public function resetPassword(Student $student): RedirectResponse
    {
        if (!$student->user) {
            return redirect()->back()
                ->with('error', 'لا يوجد حساب مستخدم مرتبط بهذا الطالب');
        }

        // Generate new temporary password
        $tempPassword = app(\App\Services\TemporaryPasswordService::class)->generate();
        
        // Note: Don't use Hash::make() - User model has 'password' => 'hashed' cast
        $student->user->update([
            'password' => $tempPassword, // Will be auto-hashed by model cast
            'must_change_password' => true,
        ]);

        return redirect()->back()
            ->with('success', 'تم إعادة تعيين كلمة المرور')
            ->with('info', 'كلمة المرور الجديدة: ' . $tempPassword);
    }

    /**
     * Delete the specified student
     */
    public function destroy(Student $student): RedirectResponse
    {
        $studentName = $student->full_name;
        $studentId = $student->student_id;

        // Delete related user account if exists
        if ($student->user) {
            // Remove user roles first
            $student->user->syncRoles([]);
            $student->user->delete();
        }

        // Delete the student record
        // Note: Related enrollments and term records will be handled by foreign key constraints
        // or can be deleted explicitly if needed
        $student->delete();

        return redirect()->route('admin.students.index')
            ->with('success', "تم حذف الطالب '{$studentName}' (الرقم الجامعي: {$studentId}) بنجاح");
    }

    /**
     * Export students to CSV
     */
    public function export(Request $request)
    {
        $query = Student::with(['user', 'program']);

        // Apply same filters as index
        if ($request->filled('program_id')) {
            $query->where('program_id', $request->program_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $students = $query->get();

        $filename = 'students_' . date('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($students) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for Excel UTF-8 support
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header row
            fputcsv($file, [
                'الرقم الجامعي',
                'الاسم الكامل',
                'البريد الإلكتروني',
                'البرنامج',
                'الحالة',
                'المعدل التراكمي',
                'الساعات المكتسبة',
                'الفصل الدراسي',
                'سنة القبول',
            ]);

            foreach ($students as $student) {
                fputcsv($file, [
                    $student->student_id,
                    $student->full_name,
                    $student->user?->email ?? 'N/A',
                    $student->program?->name ?? 'N/A',
                    $student->status,
                    $student->cumulative_gpa,
                    $student->total_credits_earned,
                    $student->current_semester,
                    $student->admission_year,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
