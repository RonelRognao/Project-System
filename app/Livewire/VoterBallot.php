<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Election;
use App\Models\Vote;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\VoteReceiptMail;

class VoterBallot extends Component
{
    public $election;
    public $selectedCandidates = [];
    public $alreadyVoted = false;

    public function mount()
    {
        $this->election = Election::where('status', 'active')
                                  ->with('positions.candidates')
                                  ->first() ?? Election::first();

        if ($this->election && !session('otp_verified_for_' . $this->election->id)) {
            return redirect()->route('elections.otp.show', $this->election->id);
        }

        if ($this->election) {
            $this->alreadyVoted = Vote::where('user_id', Auth::id())
                                      ->where('election_id', $this->election->id)
                                      ->exists();
        }
    }

    public function submitBallot()
    {
        $this->validate([
            'selectedCandidates' => 'required|array',
        ]);

        foreach ($this->selectedCandidates as $positionId => $candidateId) {
            Vote::create([
                'user_id'      => Auth::id(),
                'election_id'  => $this->election->id,
                'position_id'  => $positionId,
                'candidate_id' => $candidateId,
            ]);
        }

        session()->forget('otp_verified_for_' . $this->election->id);

        Mail::to(Auth::user()->email)->send(new VoteReceiptMail());

        $this->alreadyVoted = true;
        session()->flash('success', 'Your ballot has been cast successfully!');
    }
}