<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\Program;
use App\Models\Student;
use App\Models\Term;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use League\Csv\Writer;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * TASK-020: Admin Reports Dashboard
 * Generate various analytics and reports for administrators
 */
class ReportsController extends Controller
{
    /**
     * Display main reports dashboard
     */
    public function index(Request $request): View
    {
        // Get filter parameters
        $termId = $request->input('term_id');
        $programId = $request->input('program_id');
        $year = $request->input('year', now()->year);

        // Get available filters
        $terms = Term::orderBy('year', 'desc')->get();
        $programs = Program::all();

        // Generate report data
        $reports = [
            'admissions' => $this->getAdmissionsReport($year, $programId),
            'enrollment' => $this->getEnrollmentReport($termId, $programId),
            'academic_performance' => $this->getAcademicPerformanceReport($termId),
            'course_utilization' => $this->getCourseUtilizationReport($termId),
        ];

        return view('admin.reports.index', compact('reports', 'terms', 'programs', 'termId', 'programId', 'year'));
    }

    /**
     * Get admissions statistics report
     */
    private function getAdmissionsReport(?int $year = null, ?int $programId = null): array
    {
        $year = $year ?? now()->year;

        $query = Applicant::whereYear('submitted_at', $year);
        
        if ($programId) {
            $query->where('program_id', $programId);
        }

        // Total applications
        $totalApplications = (clone $query)->count();

        // Applications by status
        $byStatus = (clone $query)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Applications by program
        $byProgram = (clone $query)
            ->join('programs', 'applicants.program_id', '=', 'programs.id')
            ->select('programs.name', DB::raw('count(*) as count'))
            ->groupBy('programs.id', 'programs.name')
            ->get()
            ->map(function($item) {
                return ['program' => $item->name, 'count' => $item->count];
            })
            ->toArray();

        // Acceptance rate
        $accepted = $byStatus['accepted'] ?? 0;
        $acceptanceRate = $totalApplications > 0 ? ($accepted / $totalApplications) * 100 : 0;

        return [
            'total_applications' => $totalApplications,
            'by_status' => $byStatus,
            'by_program' => $byProgram,
            'acceptance_rate' => round($acceptanceRate, 2),
            'year' => $year,
        ];
    }

    /**
     * Get enrollment statistics report
     */
    private function getEnrollmentReport(?int $termId = null, ?int $programId = null): array
    {
        if (!$termId) {
            $term = Term::where('is_active', true)->first();
            $termId = $term?->id;
        }

        if (!$termId) {
            return [
                'total_students' => 0,
                'by_program' => [],
                'by_status' => [],
                'new_students' => 0,
            ];
        }

        $query = Student::query();

        if ($programId) {
            $query->where('program_id', $programId);
        }

        // Total enrolled students
        $totalStudents = (clone $query)->where('status', 'active')->count();

        // Students by program
        $byProgram = (clone $query)
            ->where('status', 'active')
            ->join('programs', 'students.program_id', '=', 'programs.id')
            ->select('programs.name', DB::raw('count(*) as count'))
            ->groupBy('programs.id', 'programs.name')
            ->get()
            ->map(function($item) {
                return ['program' => $item->name, 'count' => $item->count];
            })
            ->toArray();

        // Students by status
        $byStatus = (clone $query)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // New students this year
        $newStudents = (clone $query)
            ->where('admission_year', now()->year)
            ->count();

        return [
            'total_students' => $totalStudents,
            'by_program' => $byProgram,
            'by_status' => $byStatus,
            'new_students' => $newStudents,
            'term_id' => $termId,
        ];
    }

    /**
     * Get academic performance report
     */
    private function getAcademicPerformanceReport(?int $termId = null): array
    {
        if (!$termId) {
            $term = Term::where('is_active', true)->first();
            $termId = $term?->id;
        }

        if (!$termId) {
            return [
                'average_gpa' => 0,
                'pass_rate' => 0,
                'fail_rate' => 0,
                'grade_distribution' => [],
                'total_enrollments' => 0,
            ];
        }

        $enrollments = Enrollment::whereHas('courseSection', function($q) use ($termId) {
            $q->where('term_id', $termId);
        })
        ->where('status', 'completed')
        ->whereNotNull('grade_points');

        $total = (clone $enrollments)->count();

        if ($total === 0) {
            return [
                'average_gpa' => 0,
                'pass_rate' => 0,
                'fail_rate' => 0,
                'grade_distribution' => [],
                'total_enrollments' => 0,
            ];
        }

        // Average GPA
        $averageGpa = (clone $enrollments)->avg('grade_points');

        // Pass/Fail rates
        $passed = (clone $enrollments)->where('grade_points', '>=', 2.0)->count();
        $failed = (clone $enrollments)->where('grade_points', '<', 2.0)->count();

        $passRate = ($passed / $total) * 100;
        $failRate = ($failed / $total) * 100;

        // Grade distribution
        $gradeDistribution = (clone $enrollments)
            ->select(DB::raw('
                CASE
                    WHEN grade_points >= 3.7 THEN "A"
                    WHEN grade_points >= 3.0 THEN "B"
                    WHEN grade_points >= 2.0 THEN "C"
                    WHEN grade_points >= 1.0 THEN "D"
                    ELSE "F"
                END as grade_letter
            '), DB::raw('count(*) as count'))
            ->groupBy('grade_letter')
            ->pluck('count', 'grade_letter')
            ->toArray();

        return [
            'average_gpa' => round($averageGpa, 2),
            'pass_rate' => round($passRate, 2),
            'fail_rate' => round($failRate, 2),
            'grade_distribution' => $gradeDistribution,
            'total_enrollments' => $total,
        ];
    }

    /**
     * Get course utilization report
     */
    private function getCourseUtilizationReport(?int $termId = null): array
    {
        if (!$termId) {
            $term = Term::where('is_active', true)->first();
            $termId = $term?->id;
        }

        if (!$termId) {
            return [
                'total_sections' => 0,
                'average_capacity_utilization' => 0,
                'full_sections' => 0,
                'underutilized_sections' => 0,
                'sections' => [],
            ];
        }

        $sections = CourseSection::where('term_id', $termId)
            ->with('course')
            ->get();

        $totalSections = $sections->count();

        if ($totalSections === 0) {
            return [
                'total_sections' => 0,
                'average_capacity_utilization' => 0,
                'full_sections' => 0,
                'underutilized_sections' => 0,
                'sections' => [],
            ];
        }

        $totalUtilization = 0;
        $fullSections = 0;
        $underutilizedSections = 0;
        $sectionDetails = [];

        foreach ($sections as $section) {
            $utilization = $section->capacity > 0 
                ? ($section->enrolled_count / $section->capacity) * 100 
                : 0;

            $totalUtilization += $utilization;

            if ($utilization >= 100) {
                $fullSections++;
            } elseif ($utilization < 50) {
                $underutilizedSections++;
            }

            $sectionDetails[] = [
                'course_code' => $section->course->code,
                'course_name' => $section->course->name,
                'section' => $section->section_number,
                'capacity' => $section->capacity,
                'enrolled' => $section->enrolled_count,
                'utilization' => round($utilization, 2),
            ];
        }

        $averageUtilization = $totalSections > 0 ? $totalUtilization / $totalSections : 0;

        // Sort by utilization (highest first)
        usort($sectionDetails, function($a, $b) {
            return $b['utilization'] <=> $a['utilization'];
        });

        return [
            'total_sections' => $totalSections,
            'average_capacity_utilization' => round($averageUtilization, 2),
            'full_sections' => $fullSections,
            'underutilized_sections' => $underutilizedSections,
            'sections' => array_slice($sectionDetails, 0, 20), // Top 20
        ];
    }

    /**
     * Export report to CSV
     */
    public function exportCsv(Request $request, string $reportType)
    {
        $termId = $request->input('term_id');
        $programId = $request->input('program_id');
        $year = $request->input('year', now()->year);

        $reportData = match($reportType) {
            'admissions' => $this->getAdmissionsReport($year, $programId),
            'enrollment' => $this->getEnrollmentReport($termId, $programId),
            'performance' => $this->getAcademicPerformanceReport($termId),
            'utilization' => $this->getCourseUtilizationReport($termId),
            default => null,
        };

        if (!$reportData) {
            abort(404, 'Report type not found');
        }

        $csv = Writer::createFromString('');
        
        // Add header based on report type
        $this->addCsvData($csv, $reportType, $reportData);

        $filename = $reportType . '_report_' . now()->format('Y-m-d') . '.csv';

        return response($csv->toString(), 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Export report to PDF
     */
    public function exportPdf(Request $request, string $reportType)
    {
        $termId = $request->input('term_id');
        $programId = $request->input('program_id');
        $year = $request->input('year', now()->year);

        $reportData = match($reportType) {
            'admissions' => $this->getAdmissionsReport($year, $programId),
            'enrollment' => $this->getEnrollmentReport($termId, $programId),
            'performance' => $this->getAcademicPerformanceReport($termId),
            'utilization' => $this->getCourseUtilizationReport($termId),
            default => null,
        };

        if (!$reportData) {
            abort(404, 'Report type not found');
        }

        $pdf = Pdf::loadView('admin.reports.pdf', [
            'reportType' => $reportType,
            'reportData' => $reportData,
            'generatedAt' => now(),
        ])
        ->setOption('isRemoteEnabled', true)
        ->setOption('isHtml5ParserEnabled', true)
        ->setOption('isFontSubsettingEnabled', true)
        ->setOption('defaultFont', 'DejaVu Sans');

        $filename = $reportType . '_report_' . now()->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Add data to CSV based on report type
     */
    private function addCsvData(Writer $csv, string $reportType, array $data): void
    {
        switch ($reportType) {
            case 'admissions':
                $csv->insertOne(['Program', 'Applications']);
                foreach ($data['by_program'] as $row) {
                    $csv->insertOne([$row['program'], $row['count']]);
                }
                break;

            case 'enrollment':
                $csv->insertOne(['Program', 'Students']);
                foreach ($data['by_program'] as $row) {
                    $csv->insertOne([$row['program'], $row['count']]);
                }
                break;

            case 'performance':
                $csv->insertOne(['Grade', 'Count']);
                foreach ($data['grade_distribution'] as $grade => $count) {
                    $csv->insertOne([$grade, $count]);
                }
                break;

            case 'utilization':
                $csv->insertOne(['Course Code', 'Course Name', 'Section', 'Capacity', 'Enrolled', 'Utilization %']);
                foreach ($data['sections'] as $section) {
                    $csv->insertOne([
                        $section['course_code'],
                        $section['course_name'],
                        $section['section'],
                        $section['capacity'],
                        $section['enrolled'],
                        $section['utilization'],
                    ]);
                }
                break;
        }
    }
}

