<?php

namespace App\Http\Controllers;

use App\Models\RaceResult;
use App\Models\Tournament;
use App\Models\RaceSchedule;
use App\Models\Team;
use Illuminate\Http\Request;

class RaceResultController extends Controller
{
    public function index($tournament_id)
    {
        $tournament = Tournament::with('category')->findOrFail($tournament_id);
        $results = RaceResult::with(['user', 'team', 'schedule'])
            ->where('tournament_id', $tournament_id)
            ->orderBy('final_position')
            ->get();

        return view('results.index', compact('tournament', 'results'));
    }

    public function create($tournament_id)
    {
        $tournament = Tournament::findOrFail($tournament_id);
        $schedules  = RaceSchedule::where('tournament_id', $tournament_id)->get();
        $teams      = Team::all();
        return view('results.create', compact('tournament', 'schedules', 'teams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tournament_id'    => 'required|exists:tournaments,id',
            'race_schedule_id' => 'nullable|exists:race_schedules,id',
            'user_id'          => 'required|exists:users,id',
            'team_id'          => 'nullable|exists:teams,id',
            'lap_time'         => 'nullable|string',
            'best_lap_time'    => 'nullable|string',
            'penalties'        => 'nullable|numeric|min:0',
            'total_points'     => 'required|numeric|min:0',
            'final_position'   => 'required|integer|min:1',
            'remarks'          => 'nullable|string',
        ]);

        RaceResult::create($validated);

        return redirect()
            ->route('results.index', $validated['tournament_id'])
            ->with('success', 'Race result recorded successfully!');
    }
}
