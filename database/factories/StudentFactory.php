<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\User;
use App\Models\Program;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        $admissionYear = fake()->numberBetween(2020, 2024);
        
        return [
            'user_id' => User::factory(),
            'program_id' => Program::factory(),
            'student_id' => 'STU' . fake()->unique()->numerify('######'),
            'national_id' => fake()->unique()->numerify('##########'),
            'full_name' => fake()->name(),
            'enrollment_date' => fake()->dateTimeBetween($admissionYear . '-09-01', $admissionYear . '-10-01'),
            'admission_year' => $admissionYear,
            'status' => 'active',
            'cumulative_gpa' => fake()->randomFloat(2, 2.0, 4.0),
            'total_credits_earned' => fake()->numberBetween(0, 120),
            'total_credits_attempted' => fake()->numberBetween(0, 120),
        ];
    }
}

