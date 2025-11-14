<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ApplicantReport implements FromCollection, WithHeadings, WithMapping
{
    protected $applicants;

    public function __construct($applicants)
    {
        $this->applicants = $applicants;
    }

    public function collection()
    {
        return $this->applicants;
    }

    public function headings(): array
    {
        return [
            'Application ID',
            'First Name',
            'Last Name',
            'Email',
            'Phone',
            'Program',
            'Status',
            'High School GPA',
            'Graduation Year',
            'Submitted At',
        ];
    }

    public function map($applicant): array
    {
        return [
            $applicant->id,
            $applicant->first_name,
            $applicant->last_name,
            $applicant->email,
            $applicant->phone,
            $applicant->program->name,
            $applicant->status,
            $applicant->high_school_gpa,
            $applicant->high_school_graduation_year,
            $applicant->submitted_at ? $applicant->submitted_at->format('Y-m-d H:i:s') : 'Not submitted',
        ];
    }
}

