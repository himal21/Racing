@extends('layouts.app')
@section('title', $team->team_name)

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-body p-4 text-center">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center"
                         style="width:80px;height:80px;background:linear-gradient(135deg,rgba(244,162,97,.2),rgba(230,57,70,.1));color:var(--racing-orange);font-size:2rem;font-weight:700;border:2px solid rgba(244,162,97,.3)">
                        {{ strtoupper(substr($team->team_name,0,1)) }}
                    </div>
                    <h4 class="mb-1">{{ $team->team_name }}</h4>
                    <p style="color:var(--neon-cyan)" class="small mb-2">{{ $team->category->category_name ?? '' }}</p>
                    @if($team->description)
                    <p class="text-muted small">{{ $team->description }}</p>
                    @endif
                    <div class="mt-3 p-2 rounded-3" style="background:#111422">
                        <p class="small text-muted mb-0"><i class="bi bi-person-badge me-1" style="color:var(--neon-cyan)"></i>
                        Captain: <strong>{{ $team->captain->name ?? 'N/A' }}</strong></p>
                    </div>
                </div>
            </div>
            <a href="{{ route('teams.index') }}" class="btn btn-outline-racing w-100">
                <i class="bi bi-arrow-left me-2"></i>Back to Teams
            </a>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-people me-2" style="color:var(--racing-orange)"></i>TEAM MEMBERS</span>
                    <span class="badge" style="background:rgba(0,245,212,.1);color:var(--neon-cyan)">
                        {{ $team->members->count() }} Members
                    </span>
                </div>
                <div class="card-body p-0">
                    @forelse($team->members as $member)
                    <div class="d-flex align-items-center gap-3 p-3" style="border-bottom:1px solid var(--card-border)">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:40px;height:40px;background:rgba(100,116,139,.2);color:#94a3b8;font-weight:700">
                            {{ strtoupper(substr($member->user->name ?? '?', 0, 1)) }}
                        </div>
                        <div class="flex-grow-1">
                            <p class="mb-0 fw-500">{{ $member->user->name ?? 'Unknown' }}</p>
                            <p class="small text-muted mb-0">{{ $member->user->email ?? '' }}</p>
                        </div>
                        <span class="badge" style="background:rgba(244,162,97,.1);color:var(--racing-orange)">
                            {{ $member->role ?? 'Member' }}
                        </span>
                    </div>
                    @empty
                    <div class="p-5 text-center text-muted">
                        <i class="bi bi-person-plus" style="font-size:2rem;opacity:.3"></i>
                        <p class="mt-2 small">No members yet.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
