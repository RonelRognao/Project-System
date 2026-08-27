<?php

namespace App\Http\Controllers;

use App\Models\Election;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\DB;

class ElectionController extends Controller
{
    public function showBallot(Election $election)
    {
        
        if (!session('otp_verified_for_' . $election->id)) {
            return redirect()->route('elections.otp.show', $election->id)
                            ->with('error', 'For your security, you must verify your identity first.');
        }

        $election->load('positions.candidates');

        return view('ballot', compact('election'));
    }

    public function submitBallot(Request $request, Election $election)
    {
        
        $validated = $request->validate([
            'votes' => 'required|array',
            'votes.*' => 'required|exists:candidates,id',
        ]);

        
        $hasVoted = \App\Models\Vote::where('user_id', Auth::id())
                                    ->where('election_id', $election->id)
                                    ->exists();
        
        if ($hasVoted) {
            return redirect()->route('dashboard')->with('error', 'You have already voted in this election.');
        }

        
        DB::transaction(function () use ($validated, $election) {
            foreach ($validated['votes'] as $positionId => $candidateId) {
                \App\Models\Vote::create([
                    'user_id' => Auth::id(), 
                    'election_id' => $election->id,
                    'position_id' => $positionId,
                    'candidate_id' => $candidateId,
                ]);
            }
        });

        
        return redirect()->route('dashboard')->with('success', 'Your official ballot has been securely submitted!');
    }
}
