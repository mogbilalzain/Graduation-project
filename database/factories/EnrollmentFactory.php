<?php

namespace Database\Factories;

use App\Models\Enrollment;
use App\Models\Student;
use App\Models\CourseSection;
use App\Models\Term;
use Illuminate\Database\Eloquent\Factories\Factory;

class EnrollmentFactory extends Factory
{
    protected $model = Enrollment::class;

    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'course_section_id' => CourseSection::factory(),
            'term_id' => Term::factory(),
            'status' => 'enrolled',
            'enrollment_date' => now(),
        ];
    }
}

