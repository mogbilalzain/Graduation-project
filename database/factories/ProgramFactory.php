<?php

namespace Database\Factories;

use App\Models\Program;
use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProgramFactory extends Factory
{
    protected $model = Program::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Bachelor of Science in Computer Science',
                'Bachelor of Arts in Mathematics',
                'Master of Science in Physics',
                'Doctor of Philosophy in Chemistry',
            ]),
            'code' => strtoupper(fake()->unique()->bothify('???-####')),
            'department_id' => Department::factory(),
            'description' => fake()->paragraph(),
            'degree_type' => fake()->randomElement(['bachelor', 'master', 'phd', 'diploma']),
            'duration_years' => fake()->numberBetween(2, 6),
            'total_credits_required' => fake()->numberBetween(120, 180),
            'min_gpa' => 2.00,
            'is_active' => true,
        ];
    }
}

