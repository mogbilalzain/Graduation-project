<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'program_id',
        'student_id',
        'national_id',
        'full_name',
        'enrollment_date',
        'graduation_date',
        'admission_year',
        'admission_term_id',
        'expected_graduation_date',
        'current_semester',
        'status',
        'academic_standing',
        'cumulative_gpa',
        'total_credits_earned',
        'total_credits_attempted',
        'photo_path',
        'id_document_path',
        'emergency_contact_name',
        'emergency_contact_relationship',
        'emergency_contact_phone',
        'emergency_contact_email',
        'notification_preferences',
        'preferred_language',
        'profile_completed',
        'profile_completed_at',
    ];

    protected function casts(): array
    {
        return [
            'enrollment_date' => 'date',
            'graduation_date' => 'date',
            'expected_graduation_date' => 'date',
            'admission_year' => 'integer',
            'cumulative_gpa' => 'decimal:2',
            'total_credits_earned' => 'integer',
            'total_credits_attempted' => 'integer',
            'current_semester' => 'integer',
            'notification_preferences' => 'array',
            'profile_completed' => 'boolean',
            'profile_completed_at' => 'datetime',
        ];
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function admissionTerm()
    {
        return $this->belongsTo(Term::class, 'admission_term_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function termRecords()
    {
        return $this->hasMany(StudentTermRecord::class);
    }

    public function waitlists()
    {
        return $this->hasMany(Waitlist::class);
    }

    public function graduationApplication()
    {
        return $this->hasOne(GraduationApplication::class);
    }

    // Current enrollments
    public function currentEnrollments()
    {
        return $this->enrollments()->where('status', 'registered');
    }

    // Completed enrollments
    public function completedEnrollments()
    {
        return $this->enrollments()->where('status', 'completed');
    }

    // Helper methods
    public function canRegister()
    {
        return $this->status === 'active' &&
               !in_array($this->academic_standing, ['suspension']) &&
               $this->cumulative_gpa >= config('app.min_gpa_for_registration', 2.0);
    }

    public function calculateGPA()
    {
        $completedEnrollments = $this->enrollments()
            ->where('status', 'completed')
            ->whereNotNull('grade_points')
            ->get();

        if ($completedEnrollments->isEmpty()) {
            return 0.00;
        }

        $totalPoints = 0;
        $totalCredits = 0;

        foreach ($completedEnrollments as $enrollment) {
            $section = $enrollment->courseSection;
            $course = $section->course;
            $totalPoints += $enrollment->grade_points * $course->credits;
            $totalCredits += $course->credits;
        }

        return $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : 0.00;
    }

    /**
     * Get maximum allowed credits based on GPA
     */
    public function getMaxAllowedCredits(): int
    {
        if ($this->academic_standing === 'deans_list' || $this->cumulative_gpa >= 3.70) {
            return 21;
        }

        if ($this->academic_standing === 'probation' || $this->cumulative_gpa < 2.00) {
            return 12;
        }

        return 18; // Default for good standing
    }

    /**
     * Get degree completion percentage
     */
    public function getDegreeProgress(): float
    {
        $requiredCredits = $this->program->total_credits ?? 120;
        return ($this->total_credits_earned / $requiredCredits) * 100;
    }

    /**
     * Check if eligible for graduation
     */
    public function isEligibleForGraduation(): bool
    {
        $requiredCredits = $this->program->total_credits ?? 120;
        $minGPA = 2.00;

        return $this->total_credits_earned >= $requiredCredits &&
               $this->cumulative_gpa >= $minGPA &&
               $this->status === 'active';
    }

    /**
     * Mark profile as completed
     */
    public function completeProfile(): void
    {
        $this->profile_completed = true;
        $this->profile_completed_at = now();
        $this->save();
    }

    /**
     * Update academic standing based on GPA
     */
    public function updateAcademicStanding(): void
    {
        if ($this->cumulative_gpa >= 3.70) {
            $this->academic_standing = 'deans_list';
        } elseif ($this->cumulative_gpa >= 3.00) {
            $this->academic_standing = 'good_standing';
        } elseif ($this->cumulative_gpa >= 2.00) {
            $this->academic_standing = 'acceptable';
        } elseif ($this->cumulative_gpa >= 1.70) {
            $this->academic_standing = 'probation';
        } else {
            $this->academic_standing = 'suspension';
        }

        $this->save();
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByProgram($query, $programId)
    {
        return $query->where('program_id', $programId);
    }

    public function scopeOnDeansList($query)
    {
        return $query->where('academic_standing', 'deans_list');
    }
}

