<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CandidateController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position_id' => 'required|exists:positions,id', 
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
            'manifesto' => 'nullable|string',
        ]);

        $path = null;
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('candidates', 'public'); 
        }

        Candidate::create([
            'name' => $request->name,
            'position_id' => $request->position_id,
            'photo' => $path,
            'manifesto' => $request->manifesto,
        ]);

        return back()->with('success', 'Candidate added successfully!');
    }

    public function destroy(Candidate $candidate)
    {
        if ($candidate->photo) {
            Storage::disk('public')->delete($candidate->photo);
        }

        $candidate->delete();

        return back()->with('success', 'Candidate deleted successfully!');
    }
}