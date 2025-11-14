<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GradeHistory extends Model
{
    use HasFactory;

    protected $table = 'grade_history';

    protected $fillable = [
        'enrollment_id',
        'grade',
        'letter_grade',
        'grade_points',
        'entered_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'grade' => 'decimal:2',
            'grade_points' => 'decimal:2',
        ];
    }

    // Relationships
    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function enteredBy()
    {
        return $this->belongsTo(User::class, 'entered_by');
    }
}

