@extends('layouts.app')
@section('title', $tournament->tournament_name)

@section('content')
<div class="container py-5">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb" style="--bs-breadcrumb-divider-color:var(--text-muted)">
            <li class="breadcrumb-item"><a href="{{ route('tournaments.index') }}" style="color:var(--neon-cyan)">Tournaments</a></li>
            <li class="breadcrumb-item active text-muted">{{ $tournament->tournament_name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        {{-- Main Info --}}
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-trophy me-2" style="color:var(--racing-orange)"></i>TOURNAMENT DETAILS</span>
                    <span class="badge
                        {{ $tournament->status=='Upcoming' ? 'badge-status-upcoming' :
                           ($tournament->status=='Ongoing'  ? 'badge-status-ongoing'  : 'badge-status-completed') }}">
                        {{ $tournament->status }}
                    </span>
                </div>
                <div class="card-body p-4">
                    <h2 class="section-title mb-1" style="font-size:1.6rem">{{ $tournament->tournament_name }}</h2>
                    <p style="color:var(--neon-cyan)" class="mb-3">
                        <i class="bi bi-controller me-1"></i>{{ $tournament->category->category_name ?? 'N/A' }}
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background:#111422">
                                <p class="text-muted small mb-1"><i class="bi bi-geo-alt me-1"></i>Venue</p>
                                <p class="mb-0 fw-500">{{ $tournament->venue ?: 'To be announced' }}</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background:#111422">
                                <p class="text-muted small mb-1"><i class="bi bi-arrow-repeat me-1"></i>Total Laps</p>
                                <p class="mb-0 fw-500">{{ $tournament->total_laps }}</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background:#111422">
                                <p class="text-muted small mb-1"><i class="bi bi-calendar-event me-1"></i>Start Date</p>
                                <p class="mb-0 fw-500">{{ \Carbon\Carbon::parse($tournament->start_date)->format('d M Y') }}</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background:#111422">
                                <p class="text-muted small mb-1"><i class="bi bi-calendar-check me-1"></i>End Date</p>
                                <p class="mb-0 fw-500">{{ \Carbon\Carbon::parse($tournament->end_date)->format('d M Y') }}</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background:#111422">
                                <p class="text-muted small mb-1"><i class="bi bi-currency-dollar me-1"></i>Entry Fee</p>
                                <p class="mb-0 fw-500" style="color:var(--racing-orange)">₹{{ number_format($tournament->entry_fee, 2) }}</p>
                            </div>
                        </div>
                    </div>

                    @if($tournament->tournament_rules)
                    <div class="p-3 rounded-3" style="background:rgba(0,245,212,.05);border:1px solid rgba(0,245,212,.1)">
                        <p class="small mb-2" style="color:var(--neon-cyan)"><i class="bi bi-book me-1"></i>Tournament Rules</p>
                        <p class="small text-muted mb-0">{{ $tournament->tournament_rules }}</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Race Schedules --}}
            @if($tournament->raceSchedules->count())
            <div class="card">
                <div class="card-header py-3">
                    <i class="bi bi-calendar3 me-2" style="color:var(--neon-cyan)"></i>RACE SCHEDULE
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead><tr>
                            <th>#</th><th>Race Name</th><th>Date &amp; Time</th><th>Track</th><th>Status</th>
                        </tr></thead>
                        <tbody>
                            @foreach($tournament->raceSchedules as $i => $s)
                            <tr>
                                <td>{{ $i+1 }}</td>
                                <td>{{ $s->race_name }}</td>
                                <td>{{ \Carbon\Carbon::parse($s->race_date)->format('d M Y') }} {{ $s->race_time }}</td>
                                <td>{{ $s->track_name ?: 'TBD' }}</td>
                                <td><span class="badge badge-status-{{ strtolower($s->status) }}">{{ $s->status }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>

        {{-- Sidebar Actions --}}
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header py-3"><i class="bi bi-lightning me-2" style="color:var(--racing-orange)"></i>ACTIONS</div>
                <div class="card-body d-grid gap-3 p-4">
                    @if($tournament->status == 'Upcoming')
                    <a href="{{ route('registrations.create') }}" class="btn btn-racing w-100">
                        <i class="bi bi-clipboard-plus me-2"></i>Register Now
                    </a>
                    @endif
                    <a href="{{ route('leaderboard.index', $tournament->id) }}" class="btn btn-cyan w-100">
                        <i class="bi bi-bar-chart me-2"></i>View Leaderboard
                    </a>
                    @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.results.create', $tournament->id) }}" class="btn" style="border:1px solid #22c55e;color:#22c55e">
                        <i class="bi bi-pencil-square me-2"></i>Enter Race Result
                    </a>
                    @endif
                    <a href="{{ route('tournaments.index') }}" class="btn btn-outline-racing w-100">
                        <i class="bi bi-arrow-left me-2"></i>Back to Tournaments
                    </a>
                </div>
            </div>

            {{-- Category Info --}}
            @if($tournament->category)
            <div class="card">
                <div class="card-header py-3"><i class="bi bi-controller me-2" style="color:var(--neon-cyan)"></i>CATEGORY INFO</div>
                <div class="card-body p-4">
                    <h6 style="color:var(--neon-cyan)">{{ $tournament->category->category_name }}</h6>
                    <p class="small text-muted mb-2">{{ $tournament->category->description }}</p>
                    @if($tournament->category->rules)
                    <p class="small text-muted mb-0"><strong>Rules:</strong> {{ $tournament->category->rules }}</p>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
