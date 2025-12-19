<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Applicant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'form_template_id',
        'user_id',
        'student_id',
        'first_name',
        'last_name',
        'email',
        'university_email',
        'phone',
        'date_of_birth',
        'gender',
        'nationality',
        'address',
        'program_id',
        'term_id',
        'high_school_name',
        'high_school_gpa',
        'high_school_graduation_year',
        'previous_education',
        'personal_statement',
        'transcript_path',
        'id_document_path',
        'photo_path',
        'certificate_path',
        'status',
        'ranking_score',
        'reviewer_notes',
        'reviewed_by',
        'reviewed_at',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'high_school_gpa' => 'decimal:2',
            'ranking_score' => 'decimal:2',
            'high_school_graduation_year' => 'integer',
            'reviewed_at' => 'datetime',
            'submitted_at' => 'datetime',
        ];
    }

    // Relationships
    public function formTemplate()
    {
        return $this->belongsTo(FormTemplate::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function term()
    {
        return $this->belongsTo(Term::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    /**
     * Check if applicant already has an account created
     */
    public function hasAccountCreated(): bool
    {
        return $this->user_id !== null;
    }

    /**
     * Check if applicant is already approved
     */
    public function isApproved(): bool
    {
        return $this->status === 'accepted';
    }

    // Helper methods
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function submit()
    {
        $this->status = 'submitted';
        $this->submitted_at = now();
        $this->save();
    }
    
    public function hasAllDocuments(): bool
    {
        return !empty($this->transcript_path) 
            && !empty($this->id_document_path) 
            && !empty($this->certificate_path);
    }
    
    public function getDocumentCompletionPercentage(): int
    {
        $total = 4; // transcript, id, certificate, photo
        $completed = 0;
        
        if ($this->transcript_path) $completed++;
        if ($this->id_document_path) $completed++;
        if ($this->certificate_path) $completed++;
        if ($this->photo_path) $completed++;
        
        return (int) (($completed / $total) * 100);
    }

    public function accept($reviewerId, $notes = null)
    {
        $this->status = 'accepted';
        $this->reviewed_by = $reviewerId;
        $this->reviewer_notes = $notes;
        $this->reviewed_at = now();
        $this->save();
    }

    public function reject($reviewerId, $notes = null)
    {
        $this->status = 'rejected';
        $this->reviewed_by = $reviewerId;
        $this->reviewer_notes = $notes;
        $this->reviewed_at = now();
        $this->save();
    }
}

