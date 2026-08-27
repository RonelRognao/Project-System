<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Position;

class CandidateFactory extends Factory
{
    public function definition(): array
    {
        return [
            'position_id' => Position::factory(), 
            'name' => fake()->name(),
            'manifesto' => fake()->realText(200),
            'photo_path' => null, 
        ];
    }
}
