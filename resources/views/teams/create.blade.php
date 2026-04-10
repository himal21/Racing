@extends('layouts.app')
@section('title', 'Create Team')

@section('content')
<div class="container py-5" style="max-width:600px">
    <h1 class="section-title mb-4">CREATE A TEAM</h1>
    <div class="card">
        <div class="card-header py-3"><i class="bi bi-people me-2" style="color:var(--racing-orange)"></i>TEAM DETAILS</div>
        <div class="card-body p-4">

            @if($errors->any())
            <div class="alert alert-racing py-2 mb-3 small">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
            @endif

            <form method="POST" action="{{ route('teams.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Team Name *</label>
                    <input type="text" name="team_name" class="form-control"
                           value="{{ old('team_name') }}" placeholder="e.g. Red Vipers Racing" required>
                </div>
                <div class="mb-3">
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
                <div class="mb-4">
                    <label class="form-label">Team Description</label>
                    <textarea name="description" class="form-control" rows="3"
                              placeholder="About your team...">{{ old('description') }}</textarea>
                </div>
                <div class="d-flex gap-3">
                    <button type="submit" class="btn btn-racing px-4">
                        <i class="bi bi-check-circle me-2"></i>Create Team
                    </button>
                    <a href="{{ route('teams.index') }}" class="btn btn-outline-racing">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
