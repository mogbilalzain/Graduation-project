<?php

namespace App\Services;

use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Term;
use Illuminate\Support\Collection;

/**
 * TASK-019: GPA Calculation Service
 * Calculates term GPA and cumulative GPA for students
 */
class GpaCalculationService
{
    /**
     * Grade point scale (4.0 system)
     */
    private const GRADE_SCALE = [
        'A+' => 4.00,
        'A'  => 4.00,
        'A-' => 3.70,
        'B+' => 3.30,
        'B'  => 3.00,
        'B-' => 2.70,
        'C+' => 2.30,
        'C'  => 2.00,
        'C-' => 1.70,
        'D+' => 1.30,
        'D'  => 1.00,
        'F'  => 0.00,
    ];

    /**
     * Calculate term GPA for a student
     */
    public function calculateTermGpa(Student $student, Term $term): array
    {
        $enrollments = Enrollment::where('student_id', $student->id)
            ->whereHas('courseSection', function($q) use ($term) {
                $q->where('term_id', $term->id);
            })
            ->whereIn('status', ['completed', 'passed', 'failed'])
            ->whereNotNull('final_grade')
            ->with('courseSection.course')
            ->get();

        if ($enrollments->isEmpty()) {
            return [
                'gpa' => 0.00,
                'credits_attempted' => 0,
                'credits_earned' => 0,
                'quality_points' => 0.00,
            ];
        }

        $totalCredits = 0;
        $totalQualityPoints = 0;
        $creditsEarned = 0;

        foreach ($enrollments as $enrollment) {
            $credits = $enrollment->courseSection->course->credits;
            $gradePoints = $enrollment->final_grade;

            $totalCredits += $credits;
            $totalQualityPoints += ($gradePoints * $credits);

            // Credits earned only if passed (grade >= 2.0)
            if ($gradePoints >= 2.0) {
                $creditsEarned += $credits;
            }
        }

        $gpa = $totalCredits > 0 ? $totalQualityPoints / $totalCredits : 0.00;

        return [
            'gpa' => round($gpa, 2),
            'credits_attempted' => $totalCredits,
            'credits_earned' => $creditsEarned,
            'quality_points' => round($totalQualityPoints, 2),
        ];
    }

    /**
     * Calculate cumulative GPA for a student (all terms)
     */
    public function calculateCumulativeGpa(Student $student): array
    {
        $enrollments = Enrollment::where('student_id', $student->id)
            ->whereIn('status', ['completed', 'passed', 'failed'])
            ->whereNotNull('final_grade')
            ->with('courseSection.course')
            ->get();

        if ($enrollments->isEmpty()) {
            return [
                'cumulative_gpa' => 0.00,
                'total_credits_attempted' => 0,
                'total_credits_earned' => 0,
                'total_quality_points' => 0.00,
            ];
        }

        $totalCredits = 0;
        $totalQualityPoints = 0;
        $creditsEarned = 0;

        foreach ($enrollments as $enrollment) {
            $credits = $enrollment->courseSection->course->credits;
            $gradePoints = $enrollment->final_grade;

            $totalCredits += $credits;
            $totalQualityPoints += ($gradePoints * $credits);

            if ($gradePoints >= 2.0) {
                $creditsEarned += $credits;
            }
        }

        $cumulativeGpa = $totalCredits > 0 ? $totalQualityPoints / $totalCredits : 0.00;

        return [
            'cumulative_gpa' => round($cumulativeGpa, 2),
            'total_credits_attempted' => $totalCredits,
            'total_credits_earned' => $creditsEarned,
            'total_quality_points' => round($totalQualityPoints, 2),
        ];
    }

    /**
     * Update student's GPA records
     */
    public function updateStudentGpa(Student $student): void
    {
        $cumulativeData = $this->calculateCumulativeGpa($student);

        $student->update([
            'cumulative_gpa' => $cumulativeData['cumulative_gpa'],
            'total_credits_earned' => $cumulativeData['total_credits_earned'],
            'total_credits_attempted' => $cumulativeData['total_credits_attempted'],
        ]);
    }

    /**
     * Get letter grade from numeric grade
     */
    public function getLetterGrade(float $numericGrade): string
    {
        if ($numericGrade >= 3.85) return 'A+';
        if ($numericGrade >= 3.70) return 'A';
        if ($numericGrade >= 3.30) return 'A-';
        if ($numericGrade >= 3.00) return 'B+';
        if ($numericGrade >= 2.70) return 'B';
        if ($numericGrade >= 2.30) return 'B-';
        if ($numericGrade >= 2.00) return 'C+';
        if ($numericGrade >= 1.70) return 'C';
        if ($numericGrade >= 1.30) return 'C-';
        if ($numericGrade >= 1.00) return 'D+';
        if ($numericGrade >= 0.70) return 'D';
        return 'F';
    }

    /**
     * Get academic standing based on GPA
     */
    public function getAcademicStanding(float $gpa): string
    {
        if ($gpa >= 3.70) return 'Dean\'s List';
        if ($gpa >= 3.00) return 'Good Standing';
        if ($gpa >= 2.00) return 'Satisfactory';
        if ($gpa >= 1.70) return 'Academic Warning';
        return 'Academic Probation';
    }

    /**
     * Get complete transcript data for a student
     */
    public function getTranscriptData(Student $student): array
    {
        // Get all enrollments grouped by term
        $enrollments = Enrollment::where('student_id', $student->id)
            ->whereIn('status', ['completed', 'passed', 'failed'])
            ->whereNotNull('final_grade')
            ->with(['courseSection.course', 'courseSection.term'])
            ->get()
            ->groupBy(function($enrollment) {
                return $enrollment->courseSection->term_id;
            });

        $transcriptData = [];
        $cumulativeCredits = 0;
        $cumulativeQualityPoints = 0;

        foreach ($enrollments as $termId => $termEnrollments) {
            $term = $termEnrollments->first()->courseSection->term;
            $termGpa = $this->calculateTermGpa($student, $term);

            $courses = [];
            foreach ($termEnrollments as $enrollment) {
                $courses[] = [
                    'code' => $enrollment->courseSection->course->code,
                    'name' => $enrollment->courseSection->course->name,
                    'credits' => $enrollment->courseSection->course->credits,
                    'numeric_grade' => $enrollment->final_grade,
                    'letter_grade' => $this->getLetterGrade($enrollment->final_grade),
                    'quality_points' => $enrollment->final_grade * $enrollment->courseSection->course->credits,
                ];
            }

            $cumulativeCredits += $termGpa['credits_earned'];
            $cumulativeQualityPoints += $termGpa['quality_points'];
            $cumulativeGpa = $cumulativeCredits > 0 
                ? $cumulativeQualityPoints / $termGpa['credits_attempted'] 
                : 0;

            $transcriptData[] = [
                'term' => [
                    'name' => $term->name,
                    'code' => $term->code,
                    'year' => $term->year,
                ],
                'courses' => $courses,
                'term_gpa' => $termGpa['gpa'],
                'term_credits' => $termGpa['credits_attempted'],
                'term_credits_earned' => $termGpa['credits_earned'],
                'cumulative_gpa' => round($cumulativeGpa, 2),
                'cumulative_credits' => $cumulativeCredits,
            ];
        }

        $finalGpaData = $this->calculateCumulativeGpa($student);

        return [
            'student' => [
                'id' => $student->student_id,
                'name' => $student->full_name,
                'program' => $student->program->name ?? 'N/A',
                'department' => $student->program->department->name ?? 'N/A',
                'admission_year' => $student->admission_year,
                'status' => $student->status,
            ],
            'terms' => $transcriptData,
            'summary' => [
                'cumulative_gpa' => $finalGpaData['cumulative_gpa'],
                'total_credits_attempted' => $finalGpaData['total_credits_attempted'],
                'total_credits_earned' => $finalGpaData['total_credits_earned'],
                'academic_standing' => $this->getAcademicStanding($finalGpaData['cumulative_gpa']),
            ],
        ];
    }
}

