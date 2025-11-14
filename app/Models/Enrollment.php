<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'course_section_id',
        'term_id',
        'status',
        'grade',
        'letter_grade',
        'grade_points',
        'enrollment_date',
        'drop_date',
    ];

    protected function casts(): array
    {
        return [
            'grade' => 'decimal:2',
            'grade_points' => 'decimal:2',
            'enrollment_date' => 'date',
            'drop_date' => 'date',
        ];
    }

    // Relationships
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

    public function gradeHistory()
    {
        return $this->hasMany(GradeHistory::class);
    }

    // Helper methods
    public static function getLetterGrade($numericGrade)
    {
        if ($numericGrade >= 90) return 'A';
        if ($numericGrade >= 85) return 'A-';
        if ($numericGrade >= 80) return 'B+';
        if ($numericGrade >= 75) return 'B';
        if ($numericGrade >= 70) return 'B-';
        if ($numericGrade >= 65) return 'C+';
        if ($numericGrade >= 60) return 'C';
        if ($numericGrade >= 55) return 'C-';
        if ($numericGrade >= 50) return 'D';
        return 'F';
    }

    public static function getGradePoints($letterGrade)
    {
        return match($letterGrade) {
            'A' => 4.00,
            'A-' => 3.70,
            'B+' => 3.30,
            'B' => 3.00,
            'B-' => 2.70,
            'C+' => 2.30,
            'C' => 2.00,
            'C-' => 1.70,
            'D' => 1.00,
            'F' => 0.00,
            default => 0.00,
        };
    }

    public function assignGrade($numericGrade, $enteredBy)
    {
        $this->grade = $numericGrade;
        $this->letter_grade = self::getLetterGrade($numericGrade);
        $this->grade_points = self::getGradePoints($this->letter_grade);
        $this->save();

        // Record grade history
        GradeHistory::create([
            'enrollment_id' => $this->id,
            'grade' => $numericGrade,
            'letter_grade' => $this->letter_grade,
            'grade_points' => $this->grade_points,
            'entered_by' => $enteredBy,
        ]);
    }
}

