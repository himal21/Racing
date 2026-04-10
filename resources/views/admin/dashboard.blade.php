@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<div class="d-flex" style="min-height:calc(100vh - 72px)">

    {{-- ═══ Sidebar ═══════════════════════════════════════════════════════════ --}}
    <aside class="admin-sidebar d-none d-lg-flex flex-column p-3">
        <p class="small text-muted text-uppercase fw-bold px-2 mb-2" style="letter-spacing:1.5px">Management</p>
        <nav class="nav flex-column">
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : 'text-muted' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('admin.tournaments.create') }}"
               class="nav-link {{ request()->routeIs('admin.tournaments.*') ? 'active' : 'text-muted' }}">
                <i class="bi bi-trophy"></i> Tournaments
            </a>
            <a href="{{ route('admin.registrations.index') }}"
               class="nav-link {{ request()->routeIs('admin.registrations.*') ? 'active' : 'text-muted' }}">
                <i class="bi bi-clipboard-check"></i> Registrations
            </a>
            <a href="{{ route('tournaments.index') }}"
               class="nav-link text-muted">
                <i class="bi bi-flag"></i> Race Results
            </a>
        </nav>
        <div class="mt-auto">
            <div class="p-3 rounded-3 text-center" style="background:rgba(0,245,212,.05);border:1px solid rgba(0,245,212,.1)">
                <i class="bi bi-shield-check" style="color:var(--neon-cyan);font-size:1.2rem"></i>
                <p class="small mb-0 mt-1" style="color:var(--neon-cyan)">Admin Panel</p>
                <p class="small text-muted mb-0">{{ auth()->user()->name }}</p>
            </div>
        </div>
    </aside>

    {{-- ═══ Main ════════════════════════════════════════════════════════════════ --}}
    <div class="flex-grow-1 p-4">
        <h1 class="section-title mb-1">ADMIN DASHBOARD</h1>
        <p class="text-muted small mb-4">Welcome back, {{ auth()->user()->name }}</p>

        {{-- Stat Cards --}}
        <div class="row g-4 mb-5">
            <div class="col-6 col-lg-3">
                <div class="stat-card" style="background:linear-gradient(135deg,#1e0a0a,#3d1515)">
                    <p class="text-muted small mb-1">Total Users</p>
                    <h2 style="color:var(--racing-red)">{{ $stats['total_users'] }}</h2>
                    <p class="small mb-0" style="color:var(--racing-red)">Registered racers</p>
                    <i class="bi bi-people icon" style="color:var(--racing-red)"></i>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card" style="background:linear-gradient(135deg,#0a1a0e,#153d28)">
                    <p class="text-muted small mb-1">Total Teams</p>
                    <h2 style="color:#22c55e">{{ $stats['total_teams'] }}</h2>
                    <p class="small mb-0" style="color:#22c55e">Racing teams</p>
                    <i class="bi bi-flag icon" style="color:#22c55e"></i>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card" style="background:linear-gradient(135deg,#050e1a,#0a1e3d)">
                    <p class="text-muted small mb-1">Active Now</p>
                    <h2 style="color:var(--neon-cyan)">{{ $stats['active_tournaments'] }}</h2>
                    <p class="small mb-0" style="color:var(--neon-cyan)">Ongoing tournaments</p>
                    <i class="bi bi-trophy icon" style="color:var(--neon-cyan)"></i>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card" style="background:linear-gradient(135deg,#1a1200,#3d2d00)">
                    <p class="text-muted small mb-1">Upcoming</p>
                    <h2 style="color:var(--racing-orange)">{{ $stats['upcoming_tournaments'] }}</h2>
                    <p class="small mb-0" style="color:var(--racing-orange)">Scheduled tournaments</p>
                    <i class="bi bi-calendar-event icon" style="color:var(--racing-orange)"></i>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="card mb-4">
            <div class="card-header py-3">
                <i class="bi bi-lightning-charge me-2" style="color:var(--racing-orange)"></i>
                QUICK ACTIONS
            </div>
            <div class="card-body p-4">
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('admin.tournaments.create') }}" class="btn btn-racing">
                        <i class="bi bi-plus-circle me-2"></i>New Tournament
                    </a>
                    <a href="{{ route('admin.registrations.index') }}" class="btn btn-outline-racing">
                        <i class="bi bi-clipboard-check me-2"></i>Manage Registrations
                    </a>
                    <a href="{{ route('tournaments.index') }}" class="btn btn-cyan">
                        <i class="bi bi-trophy me-2"></i>View All Tournaments
                    </a>
                    <a href="{{ route('teams.index') }}" class="btn" style="border:1px solid #22c55e;color:#22c55e">
                        <i class="bi bi-people me-2"></i>View Teams
                    </a>
                </div>
            </div>
        </div>

        {{-- Info Cards --}}
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header py-3">
                        <i class="bi bi-info-circle me-2" style="color:var(--neon-cyan)"></i>
                        SYSTEM INFO
                    </div>
                    <div class="card-body">
                        <table class="table table-sm mb-0">
                            <tr><td class="text-muted">Framework</td><td>Laravel 12</td></tr>
                            <tr><td class="text-muted">PHP Version</td><td>{{ PHP_VERSION }}</td></tr>
                            <tr><td class="text-muted">Database</td><td>SQLite</td></tr>
                            <tr><td class="text-muted">Session Driver</td><td>Database</td></tr>
                            <tr><td class="text-muted">Environment</td><td>{{ config('app.env') }}</td></tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header py-3">
                        <i class="bi bi-controller me-2" style="color:var(--racing-orange)"></i>
                        RACING CATEGORIES
                    </div>
                    <div class="card-body">
                        @php $cats = \App\Models\RacingCategory::all(); @endphp
                        @foreach($cats as $cat)
                        <div class="d-flex justify-content-between align-items-center py-2"
                             style="border-bottom:1px solid var(--card-border)">
                            <span>{{ $cat->category_name }}</span>
                            <span class="badge" style="background:rgba(0,245,212,.1);color:var(--neon-cyan)">
                                {{ $cat->status ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
