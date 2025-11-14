<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Program;
use Illuminate\Support\Collection;

class DegreeAuditService
{
    /**
     * Check all degree requirements for a student
     */
    public function checkRequirements(Student $student): array
    {
        $program = $student->program;
        
        return [
            'overall_progress' => $this->calculateProgress($student),
            'general_education' => $this->checkGeneralEducation($student),
            'core_major' => $this->checkCoreMajor($student),
            'major_electives' => $this->checkMajorElectives($student),
            'general_electives' => $this->checkGeneralElectives($student),
            'total_credits' => [
                'earned' => $student->total_credits_earned,
                'required' => $program->total_credits ?? 120,
                'remaining' => ($program->total_credits ?? 120) - $student->total_credits_earned,
            ],
            'gpa' => [
                'current' => $student->cumulative_gpa,
                'required' => 2.00,
                'meets_requirement' => $student->cumulative_gpa >= 2.00,
            ],
        ];
    }

    /**
     * Calculate overall degree progress
     */
    public function calculateProgress(Student $student): float
    {
        $requiredCredits = $student->program->total_credits ?? 120;
        return round(($student->total_credits_earned / $requiredCredits) * 100, 2);
    }

    /**
     * Get completed courses for student
     */
    public function getCompletedCourses(Student $student): Collection
    {
        return $student->completedEnrollments()
            ->with('courseSection.course')
            ->where('grade_points', '>=', 1.0) // Passing grade
            ->get()
            ->map(function ($enrollment) {
                $course = $enrollment->courseSection->course;
                return [
                    'code' => $course->code,
                    'name' => $course->name_ar ?? $course->name_en,
                    'credits' => $course->credits,
                    'grade' => $enrollment->final_grade,
                    'grade_points' => $enrollment->grade_points,
                    'term' => $enrollment->courseSection->term->name_ar ?? '',
                ];
            });
    }

    /**
     * Get remaining courses for student
     */
    public function getRemainingCourses(Student $student): Collection
    {
        $completedCourseIds = $this->getCompletedCourses($student)->pluck('code')->toArray();
        
        // Get all required courses for the program
        $programCourses = \App\Models\Course::where('department_id', $student->program->department_id)
            ->where('course_type', 'mandatory')
            ->whereNotIn('code', $completedCourseIds)
            ->get();

        return $programCourses->map(function ($course) {
            return [
                'code' => $course->code,
                'name' => $course->name_ar ?? $course->name_en,
                'credits' => $course->credits,
                'prerequisites' => $course->prerequisites,
                'status' => 'not_taken',
            ];
        });
    }

    /**
     * Check general education requirements
     */
    protected function checkGeneralEducation(Student $student): array
    {
        // In a real implementation, this would check against specific general ed courses
        $generalEdCredits = $this->countCreditsByCategory($student, 'general');
        $required = 30;

        return [
            'credits_earned' => $generalEdCredits,
            'credits_required' => $required,
            'percentage' => round(($generalEdCredits / $required) * 100, 2),
            'completed' => $generalEdCredits >= $required,
        ];
    }

    /**
     * Check core major requirements
     */
    protected function checkCoreMajor(Student $student): array
    {
        $coreMajorCredits = $this->countCreditsByCategory($student, 'mandatory');
        $required = 60;

        return [
            'credits_earned' => $coreMajorCredits,
            'credits_required' => $required,
            'percentage' => round(($coreMajorCredits / $required) * 100, 2),
            'completed' => $coreMajorCredits >= $required,
        ];
    }

    /**
     * Check major elective requirements
     */
    protected function checkMajorElectives(Student $student): array
    {
        // This would check for department electives
        $electiveCredits = $this->countCreditsByCategory($student, 'elective');
        $required = 15;

        return [
            'credits_earned' => min($electiveCredits, $required),
            'credits_required' => $required,
            'percentage' => round((min($electiveCredits, $required) / $required) * 100, 2),
            'completed' => $electiveCredits >= $required,
        ];
    }

    /**
     * Check general elective requirements
     */
    protected function checkGeneralElectives(Student $student): array
    {
        // Calculate remaining credits needed
        $totalEarned = $student->total_credits_earned;
        $totalRequired = $student->program->total_credits ?? 120;
        $specificRequired = 30 + 60 + 15; // Gen Ed + Core + Major Electives
        $generalElectiveRequired = $totalRequired - $specificRequired;
        $generalElectiveEarned = max(0, $totalEarned - $specificRequired);

        return [
            'credits_earned' => $generalElectiveEarned,
            'credits_required' => $generalElectiveRequired,
            'percentage' => round(($generalElectiveEarned / $generalElectiveRequired) * 100, 2),
            'completed' => $generalElectiveEarned >= $generalElectiveRequired,
        ];
    }

    /**
     * Count credits by course category
     */
    protected function countCreditsByCategory(Student $student, string $category): int
    {
        return $student->completedEnrollments()
            ->whereHas('courseSection.course', function ($query) use ($category) {
                $query->where('course_type', $category);
            })
            ->with('courseSection.course')
            ->get()
            ->sum(function ($enrollment) {
                return $enrollment->courseSection->course->credits;
            });
    }

    /**
     * What-if analysis: Check requirements for different program
     */
    public function whatIfAnalysis(Student $student, int $newProgramId): array
    {
        $newProgram = Program::find($newProgramId);
        $completedCourses = $this->getCompletedCourses($student);

        // Calculate how many credits would transfer
        $transferableCredits = $this->calculateTransferableCredits($completedCourses, $newProgram);

        return [
            'current_program' => $student->program->name_ar ?? $student->program->name_en,
            'new_program' => $newProgram->name_ar ?? $newProgram->name_en,
            'current_credits' => $student->total_credits_earned,
            'transferable_credits' => $transferableCredits,
            'new_program_required' => $newProgram->total_credits ?? 120,
            'additional_credits_needed' => ($newProgram->total_credits ?? 120) - $transferableCredits,
        ];
    }

    /**
     * Calculate transferable credits
     */
    protected function calculateTransferableCredits(Collection $completedCourses, Program $newProgram): int
    {
        // Simplified: In reality, would check course equivalencies
        return $completedCourses->sum('credits');
    }
}
