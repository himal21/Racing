<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Tournament;
use App\Models\Team;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        // Statistics required for admin dashboard
        $stats = [
            'total_users' => User::count(),
            'total_teams' => Team::count(),
            'active_tournaments' => Tournament::where('status', 'Ongoing')->count(),
            'upcoming_tournaments' => Tournament::where('status', 'Upcoming')->count()
        ];
        
        return view('admin.dashboard', compact('stats'));
    }

    public function userDashboard()
    {
        // Identify the current authenticated racer (mock or real auth)
        $user = auth()->user();
        if(!$user) { return redirect('/login'); }

        $myTeams = $user->teamMemberships()->with('team')->get();
        $myTournaments = $user->preferredCategory ? $user->preferredCategory->tournaments : [];

        return view('user.dashboard', compact('user', 'myTeams', 'myTournaments'));
    }
}
