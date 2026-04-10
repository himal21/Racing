<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Tournament;
use App\Models\Team;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index()
    {
        $registrations = Registration::with(['tournament', 'team', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('registrations.index', compact('registrations'));
    }

    public function create()
    {
        $tournaments = Tournament::where('status', 'Upcoming')->get();
        $teams = Team::where('captain_id', auth()->id())->get();
        return view('registrations.create', compact('tournaments', 'teams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tournament_id' => 'required|exists:tournaments,id',
            'team_id'       => 'nullable|exists:teams,id',
        ]);

        // Prevent duplicate registration
        $exists = Registration::where('tournament_id', $validated['tournament_id'])
            ->where('user_id', auth()->id())->exists();

        if ($exists) {
            return back()->with('error', 'You are already registered for this tournament.');
        }

        Registration::create([
            ...$validated,
            'user_id' => auth()->id(),
            'status'  => 'Pending',
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Registration submitted! Awaiting approval.');
    }

    public function updateStatus(Request $request, $id)
    {
        $registration = Registration::findOrFail($id);
        $registration->update(['status' => $request->status]);
        return back()->with('success', 'Registration status updated.');
    }
}
