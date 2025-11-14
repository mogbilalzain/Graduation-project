<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Term extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'type',
        'year',
        'start_date',
        'end_date',
        'registration_start_date',
        'registration_end_date',
        'add_drop_deadline',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
            'registration_start_date' => 'date',
            'registration_end_date' => 'date',
            'add_drop_deadline' => 'date',
            'is_active' => 'boolean',
        ];
    }

    // Relationships
    public function courseSections()
    {
        return $this->hasMany(CourseSection::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function applicants()
    {
        return $this->hasMany(Applicant::class);
    }

    public function studentTermRecords()
    {
        return $this->hasMany(StudentTermRecord::class);
    }

    // Helper methods
    public function isRegistrationOpen()
    {
        $now = now();
        return $this->is_active &&
               $now->gte($this->registration_start_date) &&
               $now->lte($this->registration_end_date);
    }

    public function canAddDrop()
    {
        return $this->is_active && now()->lte($this->add_drop_deadline);
    }
}

