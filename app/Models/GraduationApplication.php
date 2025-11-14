<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GraduationApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'application_number',
        'application_date',
        'expected_graduation_date',
        'ceremony_attendance',
        'number_of_guests',
        'cap_gown_size',
        'special_accommodations',
        'photography_package',
        'employment_status',
        'company_name',
        'position',
        'employment_start_date',
        'continuing_institution',
        'continuing_program',
        'preferred_email',
        'preferred_phone',
        'linkedin_profile',
        'join_alumni_association',
        'volunteer_mentorship',
        'exit_survey_responses',
        'status',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
        'submitted_at',
        'total_fees',
        'fees_paid',
        'fees_paid_at',
    ];

    protected $casts = [
        'application_date' => 'date',
        'expected_graduation_date' => 'date',
        'employment_start_date' => 'date',
        'exit_survey_responses' => 'array',
        'reviewed_at' => 'datetime',
        'submitted_at' => 'datetime',
        'fees_paid_at' => 'datetime',
        'total_fees' => 'decimal:2',
        'photography_package' => 'boolean',
        'join_alumni_association' => 'boolean',
        'volunteer_mentorship' => 'boolean',
        'fees_paid' => 'boolean',
    ];

    /**
     * Get the student that owns the application
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the reviewer (registrar/admin)
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Submit the application
     */
    public function submit(): void
    {
        $this->status = 'submitted';
        $this->submitted_at = now();
        $this->save();
    }

    /**
     * Approve the application
     */
    public function approve(int $reviewerId): void
    {
        $this->status = 'approved';
        $this->reviewed_by = $reviewerId;
        $this->reviewed_at = now();
        $this->save();
    }

    /**
     * Reject the application
     */
    public function reject(int $reviewerId, string $reason): void
    {
        $this->status = 'rejected';
        $this->rejection_reason = $reason;
        $this->reviewed_by = $reviewerId;
        $this->reviewed_at = now();
        $this->save();
    }

    /**
     * Mark fees as paid
     */
    public function markFeesPaid(): void
    {
        $this->fees_paid = true;
        $this->fees_paid_at = now();
        $this->save();
    }

    /**
     * Check if application is submitted
     */
    public function isSubmitted(): bool
    {
        return in_array($this->status, ['submitted', 'under_review', 'approved', 'rejected']);
    }

    /**
     * Check if application is approved
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check if fees are paid
     */
    public function isFeesPaid(): bool
    {
        return $this->fees_paid;
    }

    /**
     * Scope: Submitted applications
     */
    public function scopeSubmitted($query)
    {
        return $query->whereIn('status', ['submitted', 'under_review', 'approved', 'rejected']);
    }

    /**
     * Scope: Pending review
     */
    public function scopePendingReview($query)
    {
        return $query->where('status', 'submitted');
    }

    /**
     * Scope: Approved
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}
