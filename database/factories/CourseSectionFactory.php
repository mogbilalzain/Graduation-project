<?php

namespace Database\Factories;

use App\Models\CourseSection;
use App\Models\Course;
use App\Models\Term;
use App\Models\Faculty;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseSectionFactory extends Factory
{
    protected $model = CourseSection::class;

    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'term_id' => Term::factory(),
            'faculty_id' => null,
            'section_number' => fake()->randomElement(['001', '002', '003', 'A', 'B', 'C']),
            'capacity' => fake()->numberBetween(20, 50),
            'enrolled_count' => 0,
            'room' => fake()->bothify('Room ???-###'),
            'schedule' => fake()->randomElement([
                'Mon/Wed 9:00-10:30',
                'Tue/Thu 14:00-15:30',
                'Mon/Wed/Fri 10:00-11:00',
            ]),
            'delivery_mode' => fake()->randomElement(['in_person', 'online', 'hybrid']),
            'is_active' => true,
        ];
    }
}

