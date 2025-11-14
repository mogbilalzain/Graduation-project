<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Waitlist extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'course_section_id',
        'term_id',
        'position',
        'status',
        'notified_at',
        'enrolled_at',
    ];

    protected function casts(): array
    {
        return [
            'notified_at' => 'datetime',
            'enrolled_at' => 'datetime',
        ];
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function courseSection()
    {
        return $this->belongsTo(CourseSection::class);
    }

    public function term()
    {
        return $this->belongsTo(Term::class);
    }
}

