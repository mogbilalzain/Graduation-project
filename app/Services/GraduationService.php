<?php

namespace App\Services;

use App\Models\Student;
use App\Models\GraduationApplication;
use Illuminate\Support\Facades\DB;

class GraduationService
{
    protected $degreeAuditService;

    public function __construct(DegreeAuditService $degreeAuditService)
    {
        $this->degreeAuditService = $degreeAuditService;
    }

    /**
     * Check if student is eligible for graduation
     */
    public function checkEligibility(Student $student): array
    {
        $program = $student->program;
        $requiredCredits = $program->total_credits ?? 120;
        $minGPA = 2.00;

        $degreeAudit = $this->degreeAuditService->checkRequirements($student);

        $requirements = [
            'total_credits' => [
                'met' => $student->total_credits_earned >= $requiredCredits,
                'current' => $student->total_credits_earned,
                'required' => $requiredCredits,
                'remaining' => max(0, $requiredCredits - $student->total_credits_earned),
            ],
            'gpa' => [
                'met' => $student->cumulative_gpa >= $minGPA,
                'current' => $student->cumulative_gpa,
                'required' => $minGPA,
            ],
            'core_courses' => [
                'met' => $degreeAudit['core_major']['completed'],
                'percentage' => $degreeAudit['core_major']['percentage'],
            ],
            'general_education' => [
                'met' => $degreeAudit['general_education']['completed'],
                'percentage' => $degreeAudit['general_education']['percentage'],
            ],
            'electives' => [
                'met' => $degreeAudit['major_electives']['completed'],
                'percentage' => $degreeAudit['major_electives']['percentage'],
            ],
            'no_failing_grades' => [
                'met' => $this->hasNoFailingGrades($student),
            ],
            'no_outstanding_fees' => [
                'met' => $this->hasNoOutstandingFees($student),
            ],
            'no_disciplinary_issues' => [
                'met' => $this->hasNoDisciplinaryIssues($student),
            ],
            'active_status' => [
                'met' => $student->status === 'active',
            ],
        ];

        $allRequirementsMet = collect($requirements)->every(function ($requirement) {
            return $requirement['met'] ?? false;
        });

        return [
            'eligible' => $allRequirementsMet,
            'requirements' => $requirements,
            'estimated_graduation' => $this->estimateGraduationDate($student),
        ];
    }

    /**
     * Process graduation application
     */
    public function processApplication(Student $student, array $applicationData): GraduationApplication
    {
        return DB::transaction(function () use ($student, $applicationData) {
            // Generate application number
            $applicationNumber = $this->generateApplicationNumber();

            // Calculate fees
            $totalFees = $this->calculateGraduationFees($applicationData);

            // Create application
            $application = GraduationApplication::create([
                'student_id' => $student->id,
                'application_number' => $applicationNumber,
                'application_date' => now(),
                'expected_graduation_date' => $student->expected_graduation_date,
                'status' => 'draft',
                'total_fees' => $totalFees,
                ...$applicationData
            ]);

            return $application;
        });
    }

    /**
     * Generate application number
     */
    protected function generateApplicationNumber(): string
    {
        $year = now()->year;
        $lastApp = GraduationApplication::where('application_number', 'like', "GRAD-{$year}-%")
            ->orderBy('application_number', 'desc')
            ->first();

        if ($lastApp) {
            $lastNumber = (int) substr($lastApp->application_number, -5);
            $newNumber = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '00001';
        }

        return "GRAD-{$year}-{$newNumber}";
    }

    /**
     * Calculate graduation fees
     */
    protected function calculateGraduationFees(array $applicationData): float
    {
        $fees = 0.0;

        // Base graduation fee
        $fees += 500.00;

        // Diploma issuance
        $fees += 200.00;

        // Cap & gown rental
        if ($applicationData['ceremony_attendance'] === 'yes') {
            $fees += 150.00;
        }

        // Photography package
        if ($applicationData['photography_package'] ?? false) {
            $fees += 300.00;
        }

        return $fees;
    }

    /**
     * Generate transcript for student
     */
    public function generateTranscript(Student $student, bool $official = false): array
    {
        $enrollments = $student->completedEnrollments()
            ->with(['courseSection.course', 'courseSection.term'])
            ->orderBy('created_at')
            ->get();

        $transcriptData = [
            'student' => [
                'id' => $student->student_id,
                'name' => $student->full_name,
                'program' => $student->program->name_ar ?? $student->program->name_en,
                'enrollment_date' => $student->enrollment_date->format('Y-m-d'),
                'graduation_date' => $student->graduation_date?->format('Y-m-d'),
            ],
            'academic_record' => [],
            'summary' => [
                'total_credits_attempted' => $student->total_credits_attempted,
                'total_credits_earned' => $student->total_credits_earned,
                'cumulative_gpa' => $student->cumulative_gpa,
                'academic_standing' => $student->academic_standing,
            ],
            'official' => $official,
            'issued_at' => now(),
        ];

        // Group by term
        $byTerm = $enrollments->groupBy(function ($enrollment) {
            return $enrollment->courseSection->term_id;
        });

        foreach ($byTerm as $termId => $termEnrollments) {
            $term = $termEnrollments->first()->courseSection->term;
            $termCredits = 0;
            $termPoints = 0;

            $courses = $termEnrollments->map(function ($enrollment) use (&$termCredits, &$termPoints) {
                $course = $enrollment->courseSection->course;
                $termCredits += $course->credits;
                $termPoints += ($enrollment->grade_points * $course->credits);

                return [
                    'code' => $course->code,
                    'name' => $course->name_ar ?? $course->name_en,
                    'credits' => $course->credits,
                    'grade' => $enrollment->final_grade,
                    'grade_points' => $enrollment->grade_points,
                ];
            });

            $termGPA = $termCredits > 0 ? round($termPoints / $termCredits, 2) : 0.00;

            $transcriptData['academic_record'][] = [
                'term' => $term->name_ar ?? $term->name_en,
                'courses' => $courses,
                'term_credits' => $termCredits,
                'term_gpa' => $termGPA,
            ];
        }

        return $transcriptData;
    }

    /**
     * Issue diploma
     */
    public function issueDiploma(Student $student): array
    {
        $student->status = 'graduated';
        $student->graduation_date = now();
        $student->save();

        return [
            'diploma_number' => $this->generateDiplomaNumber($student),
            'issued_date' => now(),
            'student_name' => $student->full_name,
            'program' => $student->program->name_ar ?? $student->program->name_en,
            'degree_type' => $student->program->degree_type ?? 'bachelor',
            'gpa' => $student->cumulative_gpa,
            'honors' => $this->calculateHonors($student->cumulative_gpa),
        ];
    }

    /**
     * Generate diploma number
     */
    protected function generateDiplomaNumber(Student $student): string
    {
        return 'DIP-' . $student->student_id . '-' . now()->year;
    }

    /**
     * Calculate honors level
     */
    protected function calculateHonors(float $gpa): ?string
    {
        if ($gpa >= 3.90) {
            return 'summa_cum_laude';
        } elseif ($gpa >= 3.70) {
            return 'magna_cum_laude';
        } elseif ($gpa >= 3.50) {
            return 'cum_laude';
        }

        return null;
    }

    /**
     * Estimate graduation date based on current progress
     */
    protected function estimateGraduationDate(Student $student): ?string
    {
        if ($student->isEligibleForGraduation()) {
            return 'Next graduation ceremony';
        }

        $remainingCredits = ($student->program->total_credits ?? 120) - $student->total_credits_earned;
        $averageCreditsPerSemester = 15;
        $semestersRemaining = ceil($remainingCredits / $averageCreditsPerSemester);
        $monthsRemaining = $semestersRemaining * 4; // Assuming 4 months per semester

        return now()->addMonths($monthsRemaining)->format('F Y');
    }

    /**
     * Check for failing grades
     */
    protected function hasNoFailingGrades(Student $student): bool
    {
        return !$student->enrollments()
            ->where('status', 'completed')
            ->where('grade_points', '<', 1.0)
            ->exists();
    }

    /**
     * Check for outstanding fees
     */
    protected function hasNoOutstandingFees(Student $student): bool
    {
        // In a real implementation, check against financial records
        return true;
    }

    /**
     * Check for disciplinary issues
     */
    protected function hasNoDisciplinaryIssues(Student $student): bool
    {
        // In a real implementation, check against disciplinary records
        return !in_array($student->status, ['suspended']);
    }
}
