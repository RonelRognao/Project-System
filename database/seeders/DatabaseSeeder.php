<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Election;
use App\Models\Position;
use App\Models\Candidate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@voting.test',
            'password' => Hash::make('password123'), 
            'is_admin' => true, 
        ]);

        User::factory(10)->create([
            'role' => 'voter',
            'password' => Hash::make('password'),
        ]);

        $election = Election::factory()->create([
            'title' => '2026 Student Council General Election',
        ]);

        $positions = [
            ['title' => 'President', 'max_selectable' => 1],
            ['title' => 'Vice President', 'max_selectable' => 1],
            ['title' => 'Senators', 'max_selectable' => 4],
        ];

        foreach ($positions as $pos) {
            $position = Position::factory()->create([
                'election_id' => $election->id,
                'title' => $pos['title'],
                'max_selectable' => $pos['max_selectable'],
            ]);

            Candidate::factory(rand(3, 5))->create([
                'position_id' => $position->id,
            ]);
        }
    }
}
