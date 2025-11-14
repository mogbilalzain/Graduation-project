<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class DepartmentFactory extends Factory
{
    protected $model = Department::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'Computer Science',
                'Mathematics',
                'Physics',
                'Chemistry',
                'Biology',
                'Engineering',
                'Business Administration',
                'Economics',
            ]),
            'code' => strtoupper(fake()->unique()->lexify('???')),
            'description' => fake()->paragraph(),
            'is_active' => true,
        ];
    }
}

