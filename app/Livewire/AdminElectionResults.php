<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Position;

class AdminElectionResults extends Component
{
    public $election;

    public function mount($election)
    {
        $this->election = $election;
    }

    public function render()
    {
        $positions = Position::where('election_id', $this->election->id)
            ->with(['candidates' => function ($query) {
                $query->withCount('votes')->orderByDesc('votes_count');
            }])->get();

        return view('livewire.admin-election-results', [
            'positions' => $positions
        ]);
    }
}