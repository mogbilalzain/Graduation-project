<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class GradeReport implements FromCollection, WithHeadings, WithMapping
{
    protected $enrollments;
    protected $stats;

    public function __construct($enrollments, $stats)
    {
        $this->enrollments = $enrollments;
        $this->stats = $stats;
    }

    public function collection()
    {
        return $this->enrollments;
    }

    public function headings(): array
    {
        return [
            'Student ID',
            'Student Name',
            'Course Code',
            'Course Name',
            'Credits',
            'Numeric Grade',
            'Letter Grade',
            'Grade Points',
            'Pass/Fail',
        ];
    }

    public function map($enrollment): array
    {
        return [
            $enrollment->student->student_id,
            $enrollment->student->user->name,
            $enrollment->courseSection->course->code,
            $enrollment->courseSection->course->name,
            $enrollment->courseSection->course->credits,
            $enrollment->grade,
            $enrollment->letter_grade,
            $enrollment->grade_points,
            $enrollment->grade_points >= 1.0 ? 'Pass' : 'Fail',
        ];
    }
}

