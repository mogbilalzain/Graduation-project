<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicant_id',
        'document_type',
        'file_name',
        'file_path',
        'mime_type',
        'file_size',
        'verification_status',
        'verification_notes',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    // Relationships
    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Helper methods
    public function getUrlAttribute()
    {
        return Storage::url($this->file_path);
    }

    public function verify($verifierId, $notes = null)
    {
        $this->verification_status = 'verified';
        $this->verified_by = $verifierId;
        $this->verification_notes = $notes;
        $this->verified_at = now();
        $this->save();
    }

    public function rejectVerification($verifierId, $notes = null)
    {
        $this->verification_status = 'rejected';
        $this->verified_by = $verifierId;
        $this->verification_notes = $notes;
        $this->verified_at = now();
        $this->save();
    }
}

