@extends('layouts.app')
@section('title', 'Teams')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h1 class="section-title mb-1">RACING TEAMS</h1>
            <p class="text-muted small">All registered teams</p>
        </div>
        <a href="{{ route('teams.create') }}" class="btn btn-racing">
            <i class="bi bi-plus-circle me-2"></i>Create Team
        </a>
    </div>

    <div class="row g-4">
        @forelse($teams as $team)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:52px;height:52px;background:linear-gradient(135deg,rgba(244,162,97,.2),rgba(230,57,70,.2));color:var(--racing-orange);font-size:1.4rem;font-weight:700;border:1px solid rgba(244,162,97,.3)">
                            {{ strtoupper(substr($team->team_name,0,1)) }}
                        </div>
                        <div>
                            <h5 class="mb-0">{{ $team->team_name }}</h5>
                            <p class="small text-muted mb-0">
                                {{ $team->category->category_name ?? 'No category' }}
                            </p>
                        </div>
                    </div>

                    @if($team->description)
                    <p class="small text-muted mb-3">{{ Str::limit($team->description, 80) }}</p>
                    @endif

                    <div class="d-flex align-items-center justify-content-between">
                        <span class="small text-muted">
                            <i class="bi bi-person-badge me-1" style="color:var(--neon-cyan)"></i>
                            {{ $team->captain->name ?? 'N/A' }}
                        </span>
                        <a href="{{ route('teams.show', $team->id) }}" class="btn btn-sm btn-outline-racing">
                            View Team
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card p-5 text-center">
                <i class="bi bi-people" style="font-size:3rem;opacity:.3"></i>
                <p class="mt-3 text-muted">No teams have been created yet.</p>
                <a href="{{ route('teams.create') }}" class="btn btn-racing mt-2 mx-auto" style="width:fit-content">
                    Create First Team
                </a>
            </div>
        </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">{{ $teams->links() }}</div>
</div>
@endsection
