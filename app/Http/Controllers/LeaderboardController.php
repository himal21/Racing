<?php
namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Models\Leaderboard;
use App\Models\RaceResult;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    /**
     * Display the Global Leaderboard Logic across Tournaments
     */
    public function index($tournament_id)
    {
        $tournament = Tournament::with('category')->findOrFail($tournament_id);
        
        // 1. Fetch all aggregated points for this tournament grouping by Team
        // 2. Rank calculation dynamically handled by grouping and ordering
        $leaderboardData = RaceResult::where('tournament_id', $tournament_id)
            ->selectRaw('team_id, SUM(total_points) as aggregate_points, MIN(best_lap_time) as fastest_lap')
            ->groupBy('team_id')
            ->orderBy('aggregate_points', 'desc')
            ->orderBy('fastest_lap', 'asc') // Tie-breaker logic: lower lap time wins
            ->with('team')
            ->get();

        // 3. Assign Rankings
        $rank = 1;
        foreach ($leaderboardData as $entry) {
            $entry->rank = $rank++;
        }

        return view('leaderboard.index', compact('tournament', 'leaderboardData'));
    }
}
