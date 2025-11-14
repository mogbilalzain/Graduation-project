<?php

namespace Database\Factories;

use App\Models\Applicant;
use App\Models\Program;
use App\Models\Term;
use Illuminate\Database\Eloquent\Factories\Factory;

class ApplicantFactory extends Factory
{
    protected $model = Applicant::class;

    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'date_of_birth' => fake()->date('Y-m-d', '-18 years'),
            'gender' => fake()->randomElement(['male', 'female', 'other']),
            'nationality' => fake()->country(),
            'address' => fake()->address(),
            'program_id' => Program::factory(),
            'term_id' => Term::factory(),
            'high_school_name' => fake()->company() . ' High School',
            'high_school_gpa' => fake()->randomFloat(2, 2.5, 4.0),
            'high_school_graduation_year' => fake()->numberBetween(2018, 2024),
            'previous_education' => fake()->paragraph(),
            'personal_statement' => fake()->paragraphs(3, true),
            'status' => fake()->randomElement(['pending', 'under_review', 'accepted', 'rejected']),
        ];
    }
}

