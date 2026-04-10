@extends('layouts.app')
@section('title', 'Create Tournament')

@section('content')
<div class="container py-5" style="max-width:760px">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color:var(--neon-cyan)">Admin</a></li>
            <li class="breadcrumb-item"><a href="{{ route('tournaments.index') }}" style="color:var(--neon-cyan)">Tournaments</a></li>
            <li class="breadcrumb-item active text-muted">Create</li>
        </ol>
    </nav>

    <h1 class="section-title mb-4">CREATE TOURNAMENT</h1>

    <div class="card">
        <div class="card-header py-3"><i class="bi bi-trophy me-2" style="color:var(--racing-orange)"></i>TOURNAMENT DETAILS</div>
        <div class="card-body p-4">

            @if($errors->any())
            <div class="alert alert-racing py-2 mb-4 small">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
            @endif

            <form method="POST" action="{{ route('admin.tournaments.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Tournament Name *</label>
                        <input type="text" name="tournament_name" class="form-control"
                               value="{{ old('tournament_name') }}" placeholder="e.g. Grand Prix 2026" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Racing Category *</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Select Category --</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->category_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Venue</label>
                        <input type="text" name="venue" class="form-control"
                               value="{{ old('venue') }}" placeholder="e.g. Mumbai Circuit">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Start Date *</label>
                        <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">End Date *</label>
                        <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Entry Fee (₹)</label>
                        <input type="number" name="entry_fee" class="form-control" step="0.01" min="0"
                               value="{{ old('entry_fee', 0) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Total Laps *</label>
                        <input type="number" name="total_laps" class="form-control" min="1"
                               value="{{ old('total_laps', 5) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Tournament Rules</label>
                        <textarea name="tournament_rules" class="form-control" rows="4"
                                  placeholder="Describe the rules and regulations...">{{ old('tournament_rules') }}</textarea>
                    </div>
                </div>

                <div class="d-flex gap-3 mt-4">
                    <button type="submit" class="btn btn-racing px-4">
                        <i class="bi bi-check-circle me-2"></i>Create Tournament
                    </button>
                    <a href="{{ route('tournaments.index') }}" class="btn btn-outline-racing px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
