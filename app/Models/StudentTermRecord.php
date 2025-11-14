<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentTermRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'term_id',
        'term_gpa',
        'term_credits_earned',
        'term_credits_attempted',
    ];

    protected function casts(): array
    {
        return [
            'term_gpa' => 'decimal:2',
            'term_credits_earned' => 'integer',
            'term_credits_attempted' => 'integer',
        ];
    }

    // Relationships
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function term()
    {
        return $this->belongsTo(Term::class);
    }
}

