@extends('layouts.app')
@section('title', 'Enter Race Result')

@section('content')
<div class="container py-5" style="max-width:700px">
    <h1 class="section-title mb-1">ENTER RACE RESULT</h1>
    <p class="text-muted mb-4">{{ $tournament->tournament_name }}</p>

    <div class="card">
        <div class="card-header py-3">
            <i class="bi bi-pencil-square me-2" style="color:var(--racing-orange)"></i>RESULT DETAILS
        </div>
        <div class="card-body p-4">

            @if($errors->any())
            <div class="alert alert-racing py-2 mb-3 small">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
            @endif

            <form method="POST" action="{{ route('admin.results.store') }}">
                @csrf
                <input type="hidden" name="tournament_id" value="{{ $tournament->id }}">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Racer (User ID) *</label>
                        <select name="user_id" class="form-select" required>
                            <option value="">-- Select Racer --</option>
                            @foreach(\App\Models\User::where('role','racer')->get() as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Team</label>
                        <select name="team_id" class="form-select">
                            <option value="">-- No Team --</option>
                            @foreach($teams as $team)
                            <option value="{{ $team->id }}">{{ $team->team_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Race Schedule</label>
                        <select name="race_schedule_id" class="form-select">
                            <option value="">-- No specific race --</option>
                            @foreach($schedules as $s)
                            <option value="{{ $s->id }}">{{ $s->race_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Final Position *</label>
                        <input type="number" name="final_position" class="form-control" min="1"
                               value="{{ old('final_position') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Best Lap Time</label>
                        <input type="text" name="best_lap_time" class="form-control"
                               value="{{ old('best_lap_time') }}" placeholder="e.g. 1:23.456">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Lap Time</label>
                        <input type="text" name="lap_time" class="form-control"
                               value="{{ old('lap_time') }}" placeholder="e.g. 45:12.000">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Total Points *</label>
                        <input type="number" name="total_points" class="form-control" min="0" step="0.5"
                               value="{{ old('total_points', 0) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Penalties</label>
                        <input type="number" name="penalties" class="form-control" min="0" step="0.5"
                               value="{{ old('penalties', 0) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Remarks</label>
                        <textarea name="remarks" class="form-control" rows="2"
                                  placeholder="e.g. disqualified, DNF, etc.">{{ old('remarks') }}</textarea>
                    </div>
                </div>

                <div class="d-flex gap-3 mt-4">
                    <button type="submit" class="btn btn-racing px-4">
                        <i class="bi bi-save me-2"></i>Save Result
                    </button>
                    <a href="{{ route('admin.results.index', $tournament->id) }}" class="btn btn-outline-racing">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
