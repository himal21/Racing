@extends('layouts.app')
@section('title', 'Race Results — ' . $tournament->tournament_name)

@section('content')
<div class="container py-5">
    <h1 class="section-title mb-1">RACE RESULTS</h1>
    <p class="text-muted mb-4">{{ $tournament->tournament_name }}</p>

    <div class="d-flex justify-content-between mb-4 flex-wrap gap-2">
        <a href="{{ route('leaderboard.index', $tournament->id) }}" class="btn btn-cyan">
            <i class="bi bi-bar-chart me-2"></i>View Leaderboard
        </a>
        @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.results.create', $tournament->id) }}" class="btn btn-racing">
            <i class="bi bi-plus me-2"></i>Add Result
        </a>
        @endif
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>POS</th><th>RACER</th><th>TEAM</th><th>BEST LAP</th>
                        <th>POINTS</th><th>PENALTIES</th><th>REMARKS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($results as $r)
                    <tr>
                        <td>
                            @if($r->final_position == 1) 🥇
                            @elseif($r->final_position == 2) 🥈
                            @elseif($r->final_position == 3) 🥉
                            @else <span class="text-muted">#{{ $r->final_position }}</span>
                            @endif
                        </td>
                        <td class="fw-500">{{ $r->user->name ?? 'N/A' }}</td>
                        <td class="text-muted">{{ $r->team->team_name ?? '—' }}</td>
                        <td style="font-family:'Orbitron',monospace;font-size:.8rem;color:var(--neon-cyan)">
                            {{ $r->best_lap_time ?? 'N/A' }}
                        </td>
                        <td style="font-family:'Orbitron',monospace;color:var(--racing-orange)">
                            {{ $r->total_points }}
                        </td>
                        <td class="text-muted">{{ $r->penalties ?? 0 }}</td>
                        <td class="text-muted small">{{ $r->remarks ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-5">No results recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">
        <a href="{{ route('tournaments.show', $tournament->id) }}" class="btn btn-outline-racing">
            <i class="bi bi-arrow-left me-2"></i>Back to Tournament
        </a>
    </div>
</div>
@endsection
