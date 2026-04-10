@extends('layouts.app')
@section('title', 'My Dashboard')

@section('content')
<div class="container py-5">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
        <div>
            <h1 class="section-title mb-1">MY DASHBOARD</h1>
            <p class="text-muted">Welcome back, <span style="color:var(--neon-cyan)">{{ $user->name }}</span></p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('registrations.create') }}" class="btn btn-racing">
                <i class="bi bi-plus-circle me-2"></i>Register for Tournament
            </a>
            <a href="{{ route('teams.create') }}" class="btn btn-outline-racing">
                <i class="bi bi-people me-2"></i>Create Team
            </a>
        </div>
    </div>

    {{-- Profile Card --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header py-3"><i class="bi bi-person-circle me-2" style="color:var(--neon-cyan)"></i>RACER PROFILE</div>
                <div class="card-body text-center py-4">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                         style="width:80px;height:80px;background:linear-gradient(135deg,var(--racing-red),#c1121f);font-size:2rem;font-weight:700">
                        {{ strtoupper(substr($user->name,0,1)) }}
                    </div>
                    <h5 class="mb-0">{{ $user->name }}</h5>
                    <p class="text-muted small mb-3">{{ $user->email }}</p>
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        @if($user->gender)
                            <span class="badge" style="background:rgba(100,116,139,.2);color:#94a3b8">
                                <i class="bi bi-person me-1"></i>{{ $user->gender }}
                            </span>
                        @endif
                        @if($user->mobile)
                            <span class="badge" style="background:rgba(100,116,139,.2);color:#94a3b8">
                                <i class="bi bi-phone me-1"></i>{{ $user->mobile }}
                            </span>
                        @endif
                    </div>
                    @if($user->preferredCategory)
                    <div class="mt-3 p-2 rounded-3" style="background:rgba(0,245,212,.08);border:1px solid rgba(0,245,212,.15)">
                        <p class="mb-0 small" style="color:var(--neon-cyan)">
                            <i class="bi bi-trophy me-1"></i>{{ $user->preferredCategory->category_name }}
                        </p>
                        <p class="mb-0 text-muted" style="font-size:.75rem">Preferred category</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- My Teams --}}
        <div class="col-md-8">
            <div class="card h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-flag me-2" style="color:var(--racing-orange)"></i>MY TEAMS</span>
                    <a href="{{ route('teams.create') }}" class="btn btn-sm btn-outline-racing">
                        <i class="bi bi-plus me-1"></i>New Team
                    </a>
                </div>
                <div class="card-body p-0">
                    @forelse($myTeams as $membership)
                    <div class="d-flex align-items-center gap-3 p-3"
                         style="border-bottom:1px solid var(--card-border)">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:42px;height:42px;background:rgba(244,162,97,.15);color:var(--racing-orange);font-weight:700">
                            {{ strtoupper(substr($membership->team->team_name,0,1)) }}
                        </div>
                        <div class="flex-grow-1">
                            <p class="mb-0 fw-600">{{ $membership->team->team_name }}</p>
                            <p class="small text-muted mb-0">Role: {{ $membership->role ?? 'Member' }}</p>
                        </div>
                        <a href="{{ route('teams.show', $membership->team_id) }}" class="btn btn-sm btn-outline-racing">
                            View
                        </a>
                    </div>
                    @empty
                    <div class="p-5 text-center text-muted">
                        <i class="bi bi-people" style="font-size:2.5rem;opacity:.3"></i>
                        <p class="mt-2 mb-0">No team memberships yet.</p>
                        <a href="{{ route('teams.create') }}" class="btn btn-sm btn-racing mt-3">Create a Team</a>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Available Tournaments --}}
    <div class="card">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <span><i class="bi bi-trophy me-2" style="color:var(--racing-red)"></i>AVAILABLE TOURNAMENTS</span>
            <a href="{{ route('tournaments.index') }}" class="btn btn-sm btn-outline-racing">View All</a>
        </div>
        <div class="card-body p-0">
            @php $tournaments = \App\Models\Tournament::with('category')->where('status','Upcoming')->latest()->take(5)->get(); @endphp
            @forelse($tournaments as $t)
            <div class="d-flex align-items-center gap-3 p-3" style="border-bottom:1px solid var(--card-border)">
                <i class="bi bi-flag-fill" style="color:var(--racing-red);font-size:1.3rem"></i>
                <div class="flex-grow-1">
                    <p class="mb-0 fw-500">{{ $t->tournament_name }}</p>
                    <p class="small text-muted mb-0">
                        {{ $t->category->category_name ?? 'N/A' }} &bull;
                        {{ $t->venue }} &bull;
                        {{ \Carbon\Carbon::parse($t->start_date)->format('d M Y') }}
                    </p>
                </div>
                <span class="badge badge-status-upcoming">Upcoming</span>
                <a href="{{ route('tournaments.show', $t->id) }}" class="btn btn-sm btn-outline-racing">Details</a>
            </div>
            @empty
            <div class="p-4 text-center text-muted">
                <p class="mb-0">No upcoming tournaments at the moment.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
