<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\TeamMember;
use App\Models\RacingCategory;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::with(['captain', 'category'])->paginate(10);
        return view('teams.index', compact('teams'));
    }

    public function create()
    {
        $categories = RacingCategory::where('status', 1)->get();
        return view('teams.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'team_name'   => 'required|string|max:100',
            'category_id' => 'required|exists:racing_categories,id',
            'description' => 'nullable|string',
        ]);

        Team::create(array_merge($validated, ['captain_id' => auth()->id()]));

        return redirect()->route('teams.index')->with('success', 'Team created successfully!');
    }

    public function show($id)
    {
        $team = Team::with(['captain', 'category', 'members.user'])->findOrFail($id);
        return view('teams.show', compact('team'));
    }

    public function destroy($id)
    {
        $team = Team::findOrFail($id);
        $team->delete();
        return redirect()->route('teams.index')->with('success', 'Team deleted.');
    }
}
