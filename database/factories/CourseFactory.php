<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Introduction to Computer Science',
                'Data Structures and Algorithms',
                'Database Systems',
                'Operating Systems',
                'Calculus I',
                'Linear Algebra',
                'General Physics',
            ]),
            'code' => strtoupper(fake()->unique()->bothify('???-####')),
            'department_id' => Department::factory(),
            'description' => fake()->paragraph(),
            'credits' => fake()->randomElement([3, 4]),
            'level' => fake()->randomElement(['100', '200', '300', '400']),
            'is_elective' => fake()->boolean(30),
            'is_active' => true,
        ];
    }
}

