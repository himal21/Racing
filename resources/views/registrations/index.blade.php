@extends('layouts.app')
@section('title', 'Manage Registrations')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h1 class="section-title mb-1">REGISTRATIONS</h1>
            <p class="text-muted small">All tournament registration requests</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-racing">
            <i class="bi bi-arrow-left me-2"></i>Admin Panel
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>RACER</th>
                        <th>TOURNAMENT</th>
                        <th>TEAM</th>
                        <th>DATE</th>
                        <th>STATUS</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registrations as $reg)
                    <tr>
                        <td>{{ $reg->id }}</td>
                        <td>
                            <p class="mb-0 fw-500">{{ $reg->user->name ?? 'N/A' }}</p>
                            <p class="small text-muted mb-0">{{ $reg->user->email ?? '' }}</p>
                        </td>
                        <td>{{ $reg->tournament->tournament_name ?? 'N/A' }}</td>
                        <td>{{ $reg->team->team_name ?? '—' }}</td>
                        <td class="small text-muted">{{ \Carbon\Carbon::parse($reg->created_at)->format('d M Y') }}</td>
                        <td>
                            <span class="badge badge-status-{{ strtolower($reg->status) }}">{{ $reg->status }}</span>
                        </td>
                        <td>
                            @if($reg->status == 'Pending')
                            <form method="POST" action="{{ route('admin.registrations.updateStatus', $reg->id) }}" class="d-flex gap-1">
                                @csrf @method('PATCH')
                                <button name="status" value="Approved" class="btn btn-sm"
                                        style="background:rgba(34,197,94,.1);color:#22c55e;border:none">
                                    <i class="bi bi-check"></i> Approve
                                </button>
                                <button name="status" value="Rejected" class="btn btn-sm"
                                        style="background:rgba(230,57,70,.1);color:var(--racing-red);border:none">
                                    <i class="bi bi-x"></i> Reject
                                </button>
                            </form>
                            @else
                            <span class="text-muted small">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-5">No registrations found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($registrations->hasPages())
        <div class="p-3 d-flex justify-content-center">{{ $registrations->links() }}</div>
        @endif
    </div>
</div>
@endsection
