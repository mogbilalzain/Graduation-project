<?php

namespace Database\Factories;

use App\Models\Term;
use Illuminate\Database\Eloquent\Factories\Factory;

class TermFactory extends Factory
{
    protected $model = Term::class;

    public function definition(): array
    {
        $year = fake()->numberBetween(2023, 2025);
        $type = fake()->randomElement(['fall', 'spring', 'summer']);
        
        return [
            'name' => ucfirst($type) . ' ' . $year,
            'code' => $year . strtoupper(substr($type, 0, 1)),
            'type' => $type,
            'year' => $year,
            'start_date' => now()->addMonths(fake()->numberBetween(1, 3)),
            'end_date' => now()->addMonths(fake()->numberBetween(4, 6)),
            'registration_start_date' => now()->subDays(5),
            'registration_end_date' => now()->addDays(15),
            'add_drop_deadline' => now()->addDays(20),
            'is_active' => fake()->boolean(50),
        ];
    }
}

