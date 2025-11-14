<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\CourseSection;
use App\Models\Student;
use App\Models\Applicant;
use App\Models\Term;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\EnrollmentReport;
use App\Exports\GradeReport;
use App\Exports\ApplicantReport;

/**
 * @OA\Tag(name="Reports", description="Report generation and export endpoints")
 */
class ReportController extends Controller
{
    /**
     * Generate enrollment report
     */
    public function enrollmentReport(Request $request)
    {
        $validated = $request->validate([
            'term_id' => 'required|exists:terms,id',
            'format' => 'required|in:csv,pdf,json',
            'program_id' => 'nullable|exists:programs,id',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $query = Enrollment::with(['student.user', 'student.program', 'courseSection.course', 'term'])
            ->where('term_id', $validated['term_id']);

        if (isset($validated['program_id'])) {
            $query->whereHas('student', function ($q) use ($validated) {
                $q->where('program_id', $validated['program_id']);
            });
        }

        if (isset($validated['department_id'])) {
            $query->whereHas('courseSection.course', function ($q) use ($validated) {
                $q->where('department_id', $validated['department_id']);
            });
        }

        $enrollments = $query->get();

        switch ($validated['format']) {
            case 'csv':
                return Excel::download(new EnrollmentReport($enrollments), 'enrollment_report.csv');
            
            case 'pdf':
                $pdf = Pdf::loadView('reports.enrollment', ['enrollments' => $enrollments]);
                return $pdf->download('enrollment_report.pdf');
            
            case 'json':
            default:
                return response()->json([
                    'term' => Term::find($validated['term_id']),
                    'total_enrollments' => $enrollments->count(),
                    'enrollments' => $enrollments
                ]);
        }
    }

    /**
     * Generate grade report (pass/fail rates)
     */
    public function gradeReport(Request $request)
    {
        $validated = $request->validate([
            'term_id' => 'required|exists:terms,id',
            'format' => 'required|in:csv,pdf,json',
            'course_id' => 'nullable|exists:courses,id',
        ]);

        $query = Enrollment::with(['student.user', 'courseSection.course', 'term'])
            ->where('term_id', $validated['term_id'])
            ->where('status', 'completed')
            ->whereNotNull('grade');

        if (isset($validated['course_id'])) {
            $query->whereHas('courseSection', function ($q) use ($validated) {
                $q->where('course_id', $validated['course_id']);
            });
        }

        $enrollments = $query->get();

        // Calculate statistics
        $stats = $this->calculateGradeStatistics($enrollments);

        switch ($validated['format']) {
            case 'csv':
                return Excel::download(new GradeReport($enrollments, $stats), 'grade_report.csv');
            
            case 'pdf':
                $pdf = Pdf::loadView('reports.grades', [
                    'enrollments' => $enrollments,
                    'stats' => $stats
                ]);
                return $pdf->download('grade_report.pdf');
            
            case 'json':
            default:
                return response()->json([
                    'term' => Term::find($validated['term_id']),
                    'statistics' => $stats,
                    'enrollments' => $enrollments
                ]);
        }
    }

    /**
     * Generate course capacity report
     */
    public function capacityReport(Request $request)
    {
        $validated = $request->validate([
            'term_id' => 'required|exists:terms,id',
            'format' => 'required|in:csv,pdf,json',
        ]);

        $courseSections = CourseSection::with(['course.department', 'faculty.user', 'term'])
            ->where('term_id', $validated['term_id'])
            ->get()
            ->map(function ($section) {
                $section->available_seats = $section->capacity - $section->enrolled_count;
                $section->utilization_rate = $section->capacity > 0 
                    ? round(($section->enrolled_count / $section->capacity) * 100, 2) 
                    : 0;
                return $section;
            });

        switch ($validated['format']) {
            case 'csv':
                $csvData = $courseSections->map(function ($section) {
                    return [
                        'Course Code' => $section->course->code,
                        'Course Name' => $section->course->name,
                        'Section' => $section->section_number,
                        'Department' => $section->course->department->name,
                        'Faculty' => $section->faculty ? $section->faculty->user->name : 'TBA',
                        'Capacity' => $section->capacity,
                        'Enrolled' => $section->enrolled_count,
                        'Available' => $section->available_seats,
                        'Utilization %' => $section->utilization_rate,
                    ];
                })->toArray();

                $filename = 'capacity_report.csv';
                $handle = fopen('php://temp', 'w');
                
                if (!empty($csvData)) {
                    fputcsv($handle, array_keys($csvData[0]));
                    foreach ($csvData as $row) {
                        fputcsv($handle, $row);
                    }
                }
                
                rewind($handle);
                $csv = stream_get_contents($handle);
                fclose($handle);

                return response($csv, 200)
                    ->header('Content-Type', 'text/csv')
                    ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
            
            case 'pdf':
                $pdf = Pdf::loadView('reports.capacity', [
                    'sections' => $courseSections,
                    'term' => Term::find($validated['term_id'])
                ]);
                return $pdf->download('capacity_report.pdf');
            
            case 'json':
            default:
                return response()->json([
                    'term' => Term::find($validated['term_id']),
                    'course_sections' => $courseSections,
                    'summary' => [
                        'total_sections' => $courseSections->count(),
                        'total_capacity' => $courseSections->sum('capacity'),
                        'total_enrolled' => $courseSections->sum('enrolled_count'),
                        'average_utilization' => round($courseSections->avg('utilization_rate'), 2),
                    ]
                ]);
        }
    }

    /**
     * Generate applicant report
     */
    public function applicantReport(Request $request)
    {
        $validated = $request->validate([
            'term_id' => 'required|exists:terms,id',
            'format' => 'required|in:csv,pdf,json',
            'status' => 'nullable|in:pending,under_review,accepted,rejected,waitlisted',
        ]);

        $query = Applicant::with(['program.department', 'term'])
            ->where('term_id', $validated['term_id']);

        if (isset($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        $applicants = $query->get();

        // Calculate statistics
        $stats = [
            'total' => $applicants->count(),
            'by_status' => $applicants->groupBy('status')->map->count(),
            'by_program' => $applicants->groupBy('program.name')->map->count(),
            'average_gpa' => round($applicants->avg('high_school_gpa'), 2),
        ];

        switch ($validated['format']) {
            case 'csv':
                return Excel::download(new ApplicantReport($applicants), 'applicant_report.csv');
            
            case 'pdf':
                $pdf = Pdf::loadView('reports.applicants', [
                    'applicants' => $applicants,
                    'stats' => $stats
                ]);
                return $pdf->download('applicant_report.pdf');
            
            case 'json':
            default:
                return response()->json([
                    'term' => Term::find($validated['term_id']),
                    'statistics' => $stats,
                    'applicants' => $applicants
                ]);
        }
    }

    /**
     * Generate student transcript
     */
    public function studentTranscript(Student $student, Request $request)
    {
        $format = $request->get('format', 'pdf');

        $enrollments = Enrollment::where('student_id', $student->id)
            ->where('status', 'completed')
            ->with(['courseSection.course', 'term'])
            ->orderBy('term_id')
            ->get();

        $groupedByTerm = $enrollments->groupBy('term_id');

        $transcriptData = [
            'student' => $student->load(['user', 'program.department']),
            'terms' => $groupedByTerm->map(function ($termEnrollments) {
                $term = $termEnrollments->first()->term;
                $termRecord = StudentTermRecord::where('student_id', $termEnrollments->first()->student_id)
                    ->where('term_id', $term->id)
                    ->first();

                return [
                    'term' => $term,
                    'enrollments' => $termEnrollments,
                    'term_gpa' => $termRecord ? $termRecord->term_gpa : 0,
                    'term_credits' => $termRecord ? $termRecord->term_credits_earned : 0,
                ];
            }),
            'cumulative_gpa' => $student->cumulative_gpa,
            'total_credits' => $student->total_credits_earned,
        ];

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('reports.transcript', $transcriptData);
            return $pdf->download("transcript_{$student->student_id}.pdf");
        }

        return response()->json($transcriptData);
    }

    /**
     * Helper: Calculate grade statistics
     */
    private function calculateGradeStatistics($enrollments)
    {
        $total = $enrollments->count();
        
        if ($total === 0) {
            return [
                'total' => 0,
                'pass_count' => 0,
                'fail_count' => 0,
                'pass_rate' => 0,
                'fail_rate' => 0,
                'average_grade' => 0,
                'grade_distribution' => [],
            ];
        }

        $passCount = $enrollments->filter(fn($e) => $e->grade_points >= 1.0)->count();
        $failCount = $total - $passCount;

        return [
            'total' => $total,
            'pass_count' => $passCount,
            'fail_count' => $failCount,
            'pass_rate' => round(($passCount / $total) * 100, 2),
            'fail_rate' => round(($failCount / $total) * 100, 2),
            'average_grade' => round($enrollments->avg('grade'), 2),
            'grade_distribution' => $enrollments->groupBy('letter_grade')->map->count(),
        ];
    }
}

