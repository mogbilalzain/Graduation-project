<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EnrollmentReport implements FromCollection, WithHeadings, WithMapping
{
    protected $enrollments;

    public function __construct($enrollments)
    {
        $this->enrollments = $enrollments;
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
            'Email',
            'Program',
            'Course Code',
            'Course Name',
            'Section',
            'Credits',
            'Status',
            'Grade',
            'Letter Grade',
            'Enrollment Date',
        ];
    }

    public function map($enrollment): array
    {
        return [
            $enrollment->student->student_id,
            $enrollment->student->user->name,
            $enrollment->student->user->email,
            $enrollment->student->program->name,
            $enrollment->courseSection->course->code,
            $enrollment->courseSection->course->name,
            $enrollment->courseSection->section_number,
            $enrollment->courseSection->course->credits,
            $enrollment->status,
            $enrollment->grade ?? 'N/A',
            $enrollment->letter_grade ?? 'N/A',
            $enrollment->enrollment_date->format('Y-m-d'),
        ];
    }
}

