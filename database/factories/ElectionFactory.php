<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ElectionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->year() . ' ' . fake()->company() . ' Council Election',
            'description' => fake()->paragraph(),
            'start_time' => now(),
            'end_time' => now()->addDays(7),
            'status' => 'active',
        ];
    }
}