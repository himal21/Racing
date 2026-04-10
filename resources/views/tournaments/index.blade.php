@extends('layouts.app')
@section('title', 'Tournaments')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h1 class="section-title mb-1">TOURNAMENTS</h1>
            <p class="text-muted small">All racing tournaments across categories</p>
        </div>
        @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.tournaments.create') }}" class="btn btn-racing">
            <i class="bi bi-plus-circle me-2"></i>New Tournament
        </a>
        @else
        <a href="{{ route('registrations.create') }}" class="btn btn-racing">
            <i class="bi bi-clipboard-plus me-2"></i>Register for a Tournament
        </a>
        @endif
    </div>

    {{-- Filter badges --}}
    <div class="d-flex gap-2 mb-4 flex-wrap">
        <span class="badge badge-status-upcoming px-3 py-2">Upcoming</span>
        <span class="badge badge-status-ongoing px-3 py-2">Ongoing</span>
        <span class="badge badge-status-completed px-3 py-2">Completed</span>
    </div>

    <div class="row g-4">
        @forelse($tournaments as $t)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 position-relative overflow-hidden">
                {{-- accent stripe --}}
                <div style="position:absolute;top:0;left:0;width:4px;height:100%;
                    background:{{ $t->status=='Ongoing' ? 'var(--neon-cyan)' : ($t->status=='Completed' ? '#94a3b8' : 'var(--racing-red)') }}">
                </div>
                <div class="card-body ps-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge
                            {{ $t->status=='Upcoming' ? 'badge-status-upcoming' :
                               ($t->status=='Ongoing'  ? 'badge-status-ongoing'  : 'badge-status-completed') }}">
                            {{ $t->status }}
                        </span>
                        <span class="small text-muted">
                            <i class="bi bi-controller me-1"></i>{{ $t->category->category_name ?? 'N/A' }}
                        </span>
                    </div>
                    <h5 class="mb-2">{{ $t->tournament_name }}</h5>
                    <p class="small text-muted mb-3">
                        <i class="bi bi-geo-alt me-1"></i>{{ $t->venue ?: 'TBD' }}
                    </p>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="p-2 rounded-3 text-center" style="background:#111422">
                                <p class="mb-0 small text-muted">Start</p>
                                <p class="mb-0 small fw-500">{{ \Carbon\Carbon::parse($t->start_date)->format('d M Y') }}</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 rounded-3 text-center" style="background:#111422">
                                <p class="mb-0 small text-muted">End</p>
                                <p class="mb-0 small fw-500">{{ \Carbon\Carbon::parse($t->end_date)->format('d M Y') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small" style="color:var(--racing-orange)">
                            <i class="bi bi-currency-dollar"></i>
                            Entry: ₹{{ number_format($t->entry_fee, 2) }}
                        </span>
                        <span class="small text-muted">
                            <i class="bi bi-arrow-repeat me-1"></i>{{ $t->total_laps }} laps
                        </span>
                    </div>
                </div>
                <div class="card-footer" style="background:transparent;border-top:1px solid var(--card-border)">
                    <a href="{{ route('tournaments.show', $t->id) }}" class="btn btn-outline-racing btn-sm w-100">
                        View Details <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card p-5 text-center">
                <i class="bi bi-trophy" style="font-size:3rem;opacity:.3"></i>
                <p class="mt-3 text-muted">No tournaments found.</p>
                @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.tournaments.create') }}" class="btn btn-racing mt-2 mx-auto" style="width:fit-content">
                    Create First Tournament
                </a>
                @endif
            </div>
        </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $tournaments->links() }}
    </div>
</div>
@endsection
