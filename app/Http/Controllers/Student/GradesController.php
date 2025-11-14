<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Term;
use App\Services\GpaCalculationService;
use App\Services\DegreeAuditService;
use Illuminate\Http\Request;

/**
 * Phase 8: Grades & Academic Progress Controller
 * Handles viewing grades, GPA calculation, and degree audit
 */
class GradesController extends Controller
{
    protected $gpaService;
    protected $degreeAuditService;

    public function __construct(GpaCalculationService $gpaService, DegreeAuditService $degreeAuditService)
    {
        $this->gpaService = $gpaService;
        $this->degreeAuditService = $degreeAuditService;
    }

    /**
     * Display grades overview
     */
    public function index(Request $request)
    {
        $student = auth()->user()->student;

        // Get filter term
        $termId = $request->get('term_id', 'all');

        if ($termId === 'all') {
            $enrollments = $student->enrollments()
                ->whereIn('status', ['completed'])
                ->with(['courseSection.course', 'courseSection.term'])
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            $enrollments = $student->enrollments()
                ->whereIn('status', ['completed'])
                ->whereHas('courseSection', function ($q) use ($termId) {
                    $q->where('term_id', $termId);
                })
                ->with(['courseSection.course', 'courseSection.term'])
                ->get();
        }

        // Get all terms for filter
        $terms = Term::orderBy('start_date', 'desc')->get();

        // Get term records for GPA history
        $termRecords = $student->termRecords()
            ->with('term')
            ->orderBy('term_id', 'desc')
            ->get();

        // Academic standing
        $academicStanding = $this->getAcademicStandingDetails($student);

        // Calculate statistics
        $stats = [
            'cumulative_gpa' => $student->cumulative_gpa,
            'total_credits_earned' => $student->total_credits_earned,
            'total_credits_attempted' => $student->total_credits_attempted,
            'completion_rate' => $student->total_credits_attempted > 0
                ? round(($student->total_credits_earned / $student->total_credits_attempted) * 100, 1)
                : 0,
        ];

        // Grade distribution
        $gradeDistribution = $this->calculateGradeDistribution($enrollments);

        return view('student.grades.index', compact(
            'student',
            'enrollments',
            'terms',
            'termRecords',
            'academicStanding',
            'stats',
            'gradeDistribution'
        ));
    }

    /**
     * GPA Calculator (What-If Tool)
     */
    public function calculator()
    {
        $student = auth()->user()->student;

        // Get current enrollments (for simulation)
        $currentEnrollments = $student->currentEnrollments()
            ->with('courseSection.course')
            ->get();

        return view('student.grades.calculator', compact('student', 'currentEnrollments'));
    }

    /**
     * Calculate What-If GPA
     */
    public function calculateWhatIf(Request $request)
    {
        $student = auth()->user()->student;

        $request->validate([
            'grades' => 'required|array',
            'grades.*.course_credits' => 'required|numeric|min:1|max:6',
            'grades.*.expected_grade' => 'required|string|in:A,A-,B+,B,B-,C+,C,C-,D+,D,F',
        ]);

        $currentGpa = $student->cumulative_gpa;
        $currentCredits = $student->total_credits_earned;

        $newCredits = 0;
        $newQualityPoints = 0;

        foreach ($request->grades as $grade) {
            $credits = $grade['course_credits'];
            $gradePoints = $this->gradeToPoints($grade['expected_grade']);

            $newCredits += $credits;
            $newQualityPoints += ($credits * $gradePoints);
        }

        $totalCredits = $currentCredits + $newCredits;
        $totalQualityPoints = ($currentGpa * $currentCredits) + $newQualityPoints;

        $projectedGpa = $totalCredits > 0 ? round($totalQualityPoints / $totalCredits, 2) : 0.00;

        $result = [
            'current_gpa' => $currentGpa,
            'current_credits' => $currentCredits,
            'new_credits' => $newCredits,
            'projected_gpa' => $projectedGpa,
            'gpa_change' => round($projectedGpa - $currentGpa, 2),
            'total_credits' => $totalCredits,
        ];

        return response()->json($result);
    }

    /**
     * Degree Audit - View requirements
     */
    public function degreeAudit()
    {
        $student = auth()->user()->student;

        // Get complete degree audit
        $audit = $this->degreeAuditService->checkRequirements($student);

        // Get progress details
        $progress = $this->degreeAuditService->calculateProgress($student);

        // Get completed courses
        $completedCourses = $this->degreeAuditService->getCompletedCourses($student);

        // Get remaining courses (conceptual - would need program structure)
        $remainingCourses = $this->degreeAuditService->getRemainingCourses($student);

        // Group completed courses by type
        $coursesByType = $completedCourses->groupBy(function ($enrollment) {
            return $enrollment->courseSection->course->type;
        });

        return view('student.grades.degree-audit', compact(
            'student',
            'audit',
            'progress',
            'completedCourses',
            'remainingCourses',
            'coursesByType'
        ));
    }

    /**
     * Academic standing info
     */
    public function academicStanding()
    {
        $student = auth()->user()->student;

        $standingDetails = $this->getAcademicStandingDetails($student);

        // Get history of academic standing
        $standingHistory = $student->termRecords()
            ->with('term')
            ->orderBy('term_id', 'desc')
            ->get()
            ->map(function ($record) {
                return [
                    'term' => $record->term->name_ar ?? $record->term->name_en,
                    'gpa' => $record->term_gpa,
                    'cumulative_gpa' => $record->cumulative_gpa,
                    'standing' => $record->academic_standing,
                    'credits_earned' => $record->credits_earned,
                ];
            });

        // Probation information (if applicable)
        $probationInfo = null;
        if (in_array($student->academic_standing, ['probation', 'suspension'])) {
            $probationInfo = $this->getProbationInfo($student);
        }

        return view('student.grades.academic-standing', compact(
            'student',
            'standingDetails',
            'standingHistory',
            'probationInfo'
        ));
    }

    /**
     * GPA Trend (AJAX)
     */
    public function gpaTrend()
    {
        $student = auth()->user()->student;

        $termRecords = $student->termRecords()
            ->with('term')
            ->orderBy('term_id')
            ->get();

        $data = [
            'labels' => [],
            'term_gpa' => [],
            'cumulative_gpa' => [],
        ];

        foreach ($termRecords as $record) {
            $data['labels'][] = $record->term->name_ar ?? $record->term->name_en ?? 'Term ' . $record->term_id;
            $data['term_gpa'][] = (float) $record->term_gpa;
            $data['cumulative_gpa'][] = (float) $record->cumulative_gpa;
        }

        return response()->json($data);
    }

    /**
     * Grade distribution calculation
     */
    protected function calculateGradeDistribution($enrollments): array
    {
        $distribution = [
            'A' => 0,
            'B' => 0,
            'C' => 0,
            'D' => 0,
            'F' => 0,
        ];

        foreach ($enrollments as $enrollment) {
            if (!$enrollment->final_grade) continue;

            $grade = substr($enrollment->final_grade, 0, 1);
            if (isset($distribution[$grade])) {
                $distribution[$grade]++;
            }
        }

        return $distribution;
    }

    /**
     * Get academic standing details with styling
     */
    protected function getAcademicStandingDetails($student): array
    {
        $standingMap = [
            'deans_list' => [
                'label' => __('ui.deans_list'),
                'color' => 'green',
                'icon' => '🌟',
                'description' => __('ui.deans_list_desc'),
                'gpa_requirement' => 'GPA ≥ 3.75',
            ],
            'good_standing' => [
                'label' => __('ui.good_standing'),
                'color' => 'blue',
                'icon' => '✅',
                'description' => __('ui.good_standing_desc'),
                'gpa_requirement' => '3.00 ≤ GPA < 3.75',
            ],
            'acceptable' => [
                'label' => __('ui.acceptable'),
                'color' => 'yellow',
                'icon' => '⚠️',
                'description' => __('ui.acceptable_desc'),
                'gpa_requirement' => '2.00 ≤ GPA < 3.00',
            ],
            'probation' => [
                'label' => __('ui.probation'),
                'color' => 'orange',
                'icon' => '⚠️',
                'description' => __('ui.probation_desc'),
                'gpa_requirement' => 'GPA < 2.00 (First Warning)',
            ],
            'suspension' => [
                'label' => __('ui.suspension'),
                'color' => 'red',
                'icon' => '❌',
                'description' => __('ui.suspension_desc'),
                'gpa_requirement' => 'GPA < 2.00 (Repeated)',
            ],
        ];

        return $standingMap[$student->academic_standing] ?? $standingMap['good_standing'];
    }

    /**
     * Get probation information
     */
    protected function getProbationInfo($student): array
    {
        $consecutiveTermsBelow = 0;
        $termRecords = $student->termRecords()->orderBy('term_id', 'desc')->get();

        foreach ($termRecords as $record) {
            if ($record->cumulative_gpa < 2.00) {
                $consecutiveTermsBelow++;
            } else {
                break;
            }
        }

        $gpaNeeded = 2.00;
        $currentGpa = $student->cumulative_gpa;
        $creditsEarned = $student->total_credits_earned;
        $creditsToTake = 15; // Default next term credits

        // Calculate minimum GPA needed in next term
        $requiredQualityPoints = ($gpaNeeded * ($creditsEarned + $creditsToTake)) - ($currentGpa * $creditsEarned);
        $requiredNextTermGpa = $creditsToTake > 0 ? round($requiredQualityPoints / $creditsToTake, 2) : 4.00;

        return [
            'consecutive_terms' => $consecutiveTermsBelow,
            'gpa_needed' => $gpaNeeded,
            'required_next_term_gpa' => max(0, min(4.00, $requiredNextTermGpa)),
            'can_improve' => $requiredNextTermGpa <= 4.00,
            'warnings' => [
                __('ui.probation_warning_1'),
                __('ui.probation_warning_2'),
                __('ui.probation_warning_3'),
            ],
            'actions' => [
                __('ui.probation_action_1'),
                __('ui.probation_action_2'),
                __('ui.probation_action_3'),
            ],
        ];
    }

    /**
     * Convert letter grade to grade points
     */
    protected function gradeToPoints($grade): float
    {
        $map = [
            'A' => 4.00,
            'A-' => 3.75,
            'B+' => 3.50,
            'B' => 3.00,
            'B-' => 2.75,
            'C+' => 2.50,
            'C' => 2.00,
            'C-' => 1.75,
            'D+' => 1.50,
            'D' => 1.00,
            'F' => 0.00,
        ];

        return $map[$grade] ?? 0.00;
    }
}
