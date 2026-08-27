<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Election;

class DashboardController extends Controller
{
    public function index()
    {
        $elections = Election::all();

        $activeElection = Election::where('status', 'active')->first() ?? Election::first();

        if ($activeElection) {
            if (!session('otp_verified_for_' . $activeElection->id)) {
                return redirect()->route('elections.otp.show', $activeElection->id);
            }
        }

        return view('dashboard', compact('elections', 'activeElection'));
    }
}