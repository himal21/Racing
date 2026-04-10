<?php
namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Models\RacingCategory;
use Illuminate\Http\Request;

class TournamentController extends Controller
{
    public function index()
    {
        // View all tournaments
        $tournaments = Tournament::with('category')->paginate(10);
        return view('tournaments.index', compact('tournaments'));
    }

    public function create()
    {
        // Admin only Create form
        $categories = RacingCategory::all();
        return view('tournaments.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'tournament_name' => 'required|string|max:255',
            'category_id' => 'required|exists:racing_categories,id',
            'venue' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'entry_fee' => 'numeric|min:0',
            'total_laps' => 'required|integer|min:1'
        ]);

        Tournament::create($validatedData);

        return redirect()->route('tournaments.index')->with('success', 'Tournament created successfully.');
    }

    public function show($id)
    {
        $tournament = Tournament::with(['category', 'raceSchedules'])->findOrFail($id);
        return view('tournaments.show', compact('tournament'));
    }
}
