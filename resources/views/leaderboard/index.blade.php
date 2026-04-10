@extends('layouts.app')
@section('title', 'Leaderboard — ' . $tournament->tournament_name)

@section('content')
<div class="container py-5">

    {{-- Header --}}
    <div class="text-center mb-5">
        <i class="bi bi-bar-chart-line-fill" style="font-size:3rem;color:var(--neon-cyan)"></i>
        <h1 class="section-title mt-2">LEADERBOARD</h1>
        <p class="text-muted">{{ $tournament->tournament_name }} &bull; {{ $tournament->category->category_name ?? '' }}</p>
    </div>

    @if($leaderboardData->isEmpty())
    <div class="card p-5 text-center">
        <i class="bi bi-bar-chart" style="font-size:3rem;opacity:.3"></i>
        <p class="mt-3 text-muted">No race results available yet for this tournament.</p>
        <a href="{{ route('tournaments.show', $tournament->id) }}" class="btn btn-outline-racing mt-2 mx-auto" style="width:fit-content">
            Back to Tournament
        </a>
    </div>
    @else

    {{-- Top 3 Podium --}}
    @if($leaderboardData->count() >= 1)
    <div class="row justify-content-center align-items-end g-3 mb-5">
        {{-- 2nd --}}
        @if($leaderboardData->count() >= 2)
        <div class="col-3 text-center">
            <div class="p-3 rounded-3" style="background:linear-gradient(to top,#b8bec1,#d0d7de30);border:1px solid #9ca3af50;min-height:140px;display:flex;flex-direction:column;justify-content:flex-end">
                <div class="rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                     style="width:48px;height:48px;background:#9ca3af20;font-size:1.2rem;font-weight:700">
                    {{ strtoupper(substr($leaderboardData[1]->team->team_name ?? '?', 0, 1)) }}
                </div>
                <p class="small mb-0 fw-600">{{ $leaderboardData[1]->team->team_name ?? 'Team' }}</p>
                <p class="mb-0" style="color:#9ca3af;font-family:'Orbitron',monospace;font-size:.8rem">
                    {{ $leaderboardData[1]->aggregate_points }} pts
                </p>
                <div class="mt-2 fw-700" style="color:#9ca3af;font-size:1.8rem">#2</div>
            </div>
        </div>
        @endif

        {{-- 1st --}}
        <div class="col-3 text-center">
            <div class="p-3 rounded-3" style="background:linear-gradient(to top,#ffd700,#f59e0b30);border:1px solid #ffd70050;min-height:180px;display:flex;flex-direction:column;justify-content:flex-end">
                <div class="rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                     style="width:56px;height:56px;background:rgba(255,215,0,.15);font-size:1.4rem;font-weight:700;color:#ffd700">
                    {{ strtoupper(substr($leaderboardData[0]->team->team_name ?? '?', 0, 1)) }}
                </div>
                <p class="small mb-0 fw-600">{{ $leaderboardData[0]->team->team_name ?? 'Team' }}</p>
                <p class="mb-0" style="color:#ffd700;font-family:'Orbitron',monospace;font-size:.8rem">
                    {{ $leaderboardData[0]->aggregate_points }} pts
                </p>
                <div class="mt-2 fw-700" style="color:#ffd700;font-size:2.2rem">🏆 #1</div>
            </div>
        </div>

        {{-- 3rd --}}
        @if($leaderboardData->count() >= 3)
        <div class="col-3 text-center">
            <div class="p-3 rounded-3" style="background:linear-gradient(to top,#cd7f32,#b4530020);border:1px solid #cd7f3250;min-height:110px;display:flex;flex-direction:column;justify-content:flex-end">
                <div class="rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                     style="width:44px;height:44px;background:rgba(205,127,50,.15);font-size:1rem;font-weight:700;color:#cd7f32">
                    {{ strtoupper(substr($leaderboardData[2]->team->team_name ?? '?', 0, 1)) }}
                </div>
                <p class="small mb-0 fw-600">{{ $leaderboardData[2]->team->team_name ?? 'Team' }}</p>
                <p class="mb-0" style="color:#cd7f32;font-family:'Orbitron',monospace;font-size:.8rem">
                    {{ $leaderboardData[2]->aggregate_points }} pts
                </p>
                <div class="mt-2 fw-700" style="color:#cd7f32;font-size:1.6rem">#3</div>
            </div>
        </div>
        @endif
    </div>
    @endif

    {{-- Full Table --}}
    <div class="card">
        <div class="card-header py-3">
            <i class="bi bi-list-ol me-2" style="color:var(--neon-cyan)"></i>FULL STANDINGS
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>RANK</th>
                        <th>TEAM</th>
                        <th>TOTAL POINTS</th>
                        <th>FASTEST LAP</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($leaderboardData as $entry)
                    <tr @if($entry->rank <= 3) style="background:rgba(255,215,0,{{ $entry->rank==1?.05:($entry->rank==2?.03:.02) }})" @endif>
                        <td>
                            @if($entry->rank == 1) <span style="color:#ffd700;font-size:1.2rem">🥇</span>
                            @elseif($entry->rank == 2) <span style="color:#c0c0c0;font-size:1.2rem">🥈</span>
                            @elseif($entry->rank == 3) <span style="color:#cd7f32;font-size:1.2rem">🥉</span>
                            @else <span class="text-muted fw-600">#{{ $entry->rank }}</span>
                            @endif
                        </td>
                        <td class="fw-500">{{ $entry->team->team_name ?? 'Unknown Team' }}</td>
                        <td>
                            <span style="font-family:'Orbitron',monospace;color:var(--neon-cyan)">
                                {{ $entry->aggregate_points }}
                            </span>
                            <span class="text-muted small"> pts</span>
                        </td>
                        <td class="text-muted small">{{ $entry->fastest_lap ?? 'N/A' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <div class="mt-4 text-center">
        <a href="{{ route('tournaments.show', $tournament->id) }}" class="btn btn-outline-racing">
            <i class="bi bi-arrow-left me-2"></i>Back to Tournament
        </a>
    </div>
</div>
@endsection
