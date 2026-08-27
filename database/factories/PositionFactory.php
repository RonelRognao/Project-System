<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Election;

class PositionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'election_id' => Election::factory(), // Automatically creates an election if one isn't provided
            'title' => fake()->jobTitle(),
            'max_selectable' => fake()->numberBetween(1, 3),
            'display_order' => fake()->numberBetween(1, 10),
        ];
    }
}