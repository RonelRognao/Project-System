<?php

namespace App\Http\Controllers;

use App\Models\Election;
use Illuminate\Http\Request;
use App\Models\Position;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class AdminController extends Controller
{
    public function index()
    {

        $now = \Carbon\Carbon::now();

        \App\Models\Election::where('status', 'upcoming')
                ->where('start_time', '<=', $now)
                ->update(['status' => 'active']);

        \App\Models\Election::where('status', 'active')
                ->where('end_time', '<=', $now)
                ->update(['status' => 'completed']);

        $elections = Election::with(['positions.candidates' => function ($query) {
            $query->withCount('votes')->orderBy('votes_count', 'desc');
        }])->get();

        return view('admin.dashboard', compact('elections'));
    }

    public function createElection()
    {
        
        return view('admin.create_election');
    }

    public function storeElection(Request $request)
    {
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);

        
        if (now()->greaterThanOrEqualTo($request->start_time)) {
            $validated['status'] = 'active';
        } else {
            $validated['status'] = 'upcoming'; 
        }

       
        Election::create($validated);

        
        return redirect()->route('admin.dashboard')->with('success', 'New election created successfully!');
    }

    public function editElection(Election $election)
    {
        
        return view('admin.edit_election', compact('election'));
    }

    public function update(Request $request, Election $election)
    {
       
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:upcoming,active,completed', 
        ]);

        
        $election->update($validated);

        
        return redirect()->route('admin.dashboard')->with('success', 'Election status updated successfully!');
    }

    public function deleteElection(Election $election)
    {
        
        $electionTitle = $election->title; 
        
        
        $election->delete();

        
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'Deleted Election',
            'target_model' => 'Election',
            'details' => "Permanently deleted the election: " . $electionTitle,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Election permanently deleted.');
    }

    public function manageElection(Election $election)
    {
        
        $election->load(['positions.candidates' => function ($query) {
            $query->withCount('votes');
        }]);

        return view('admin.elections.manage', compact('election'));
    }

    public function storePosition(Request $request, Election $election)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        
        $election->positions()->create([
            'title' => $validated['title']
        ]);

        return back()->with('success', 'Position added successfully!');
    }

    public function storeCandidate(Request $request, Position $position)
    {
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        
        $path = null;
        if ($request->hasFile('photo')) {
            
            $path = $request->file('photo')->store('candidates', 'public'); 
        }

        $position->candidates()->create([
            'name' => $validated['name'],
            'photo' => $path, 
        ]);

        return back()->with('success', 'Candidate and profile photo added successfully!');
    }
    
    public function updateElection(Request $request, $id)
    {
        
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'start_time'  => 'required|date',
            'end_time'    => 'required|date|after:start_time',
            'status'      => 'required|in:upcoming,active,completed',
        ]);

        
        $election = \App\Models\Election::findOrFail($id);

        if ($request->status === 'active') {
            $existingActive = \App\Models\Election::where('status', 'active')
                                      ->where('id', '!=', $election->id)
                                      ->exists();

            if ($existingActive) {
                return back()->with('error', 'Cannot activate this election. Another election is currently active. Please complete or pause it first.');
            }
        }

        $election->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Election updated successfully!');
    }


    public function viewAuditLogs()
    {
        $logs = \App\Models\AuditLog::with('user')->latest()->paginate(20);

        return view('admin.audit_logs', compact('logs'));
    }

    
}
