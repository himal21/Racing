@extends('layouts.app')
@section('title', 'Register for Tournament')

@section('content')
<div class="container py-5" style="max-width:600px">
    <h1 class="section-title mb-4">TOURNAMENT REGISTRATION</h1>

    <div class="card">
        <div class="card-header py-3">
            <i class="bi bi-clipboard-plus me-2" style="color:var(--racing-orange)"></i>REGISTER YOUR ENTRY
        </div>
        <div class="card-body p-4">

            @if($errors->any())
            <div class="alert alert-racing py-2 mb-3 small">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
            @endif

            <form method="POST" action="{{ route('registrations.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Select Tournament *</label>
                    <select name="tournament_id" class="form-select" required>
                        <option value="">-- Choose Tournament --</option>
                        @foreach($tournaments as $t)
                        <option value="{{ $t->id }}" {{ old('tournament_id') == $t->id ? 'selected' : '' }}>
                            {{ $t->tournament_name }} — {{ \Carbon\Carbon::parse($t->start_date)->format('d M Y') }}
                        </option>
                        @endforeach
                    </select>
                    @if($tournaments->isEmpty())
                    <p class="text-muted small mt-1">No upcoming tournaments are open for registration.</p>
                    @endif
                </div>

                <div class="mb-4">
                    <label class="form-label">Select Your Team (optional)</label>
                    <select name="team_id" class="form-select">
                        <option value="">-- No Team --</option>
                        @foreach($teams as $team)
                        <option value="{{ $team->id }}" {{ old('team_id') == $team->id ? 'selected' : '' }}>
                            {{ $team->team_name }}
                        </option>
                        @endforeach
                    </select>
                    @if($teams->isEmpty())
                    <p class="text-muted small mt-1">
                        You haven't created a team yet.
                        <a href="{{ route('teams.create') }}" style="color:var(--neon-cyan)">Create one</a>
                    </p>
                    @endif
                </div>

                <div class="d-flex gap-3">
                    <button type="submit" class="btn btn-racing px-4" {{ $tournaments->isEmpty() ? 'disabled' : '' }}>
                        <i class="bi bi-send me-2"></i>Submit Registration
                    </button>
                    <a href="{{ route('user.dashboard') }}" class="btn btn-outline-racing">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <p class="text-muted small mt-3 text-center">
        <i class="bi bi-info-circle me-1"></i>
        Your registration will be pending admin approval.
    </p>
</div>
@endsection
