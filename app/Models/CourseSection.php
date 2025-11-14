<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'term_id',
        'faculty_id',
        'section_number',
        'capacity',
        'enrolled_count',
        'room',
        'schedule',
        'delivery_mode',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'enrolled_count' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    // Relationships
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function term()
    {
        return $this->belongsTo(Term::class);
    }

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // Helper methods
    public function hasCapacity()
    {
        return $this->enrolled_count < $this->capacity;
    }

    public function incrementEnrollment()
    {
        $this->increment('enrolled_count');
    }

    public function decrementEnrollment()
    {
        $this->decrement('enrolled_count');
    }
}

