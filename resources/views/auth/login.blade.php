@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center py-5"
     style="background: radial-gradient(ellipse at top, #1a0a0a 0%, var(--dark-bg) 60%);">
    <div class="w-100" style="max-width: 460px; padding: 0 1rem;">

        {{-- Logo --}}
        <div class="text-center mb-4">
            <div class="mb-3">
                <i class="bi bi-speedometer2" style="font-size:3rem;color:var(--racing-red)"></i>
            </div>
            <h1 class="section-title" style="font-size:1.8rem">MULTI<span style="color:var(--racing-red)">RACING</span></h1>
            <p class="text-muted small">Tournament Management System</p>
        </div>

        <div class="card shadow-lg">
            <div class="card-header py-3 text-center">
                <span class="fs-6 text-white-50">RACER LOGIN</span>
            </div>
            <div class="card-body p-4">

                @if($errors->any())
                <div class="alert alert-racing py-2 small mb-3">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    {{ $errors->first() }}
                </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}" id="loginForm">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background:#111422;border-color:var(--card-border);color:var(--neon-cyan)">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input type="email" id="email" name="email" class="form-control"
                                   value="{{ old('email') }}" placeholder="racer@example.com" required autofocus>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background:#111422;border-color:var(--card-border);color:var(--neon-cyan)">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" id="password" name="password" class="form-control"
                                   placeholder="••••••••" required>
                            <button class="btn" type="button" id="togglePwd"
                                    style="background:#111422;border-color:var(--card-border);color:var(--text-muted)">
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-4 d-flex align-items-center justify-content-between">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small text-muted" for="remember">Remember me</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-racing w-100 py-2 mb-3">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                    </button>

                    <div class="text-center small text-muted">
                        New racer?
                        <a href="{{ route('register') }}" style="color:var(--neon-cyan);text-decoration:none">
                            Create an account
                        </a>
                    </div>
                </form>

                {{-- Demo credentials --}}
                <div class="mt-4 p-3 rounded-3" style="background:#0d0e17;border:1px solid #2a2d3e">
                    <p class="small text-muted mb-2"><i class="bi bi-info-circle me-1"></i>Demo Credentials</p>
                    <p class="small mb-1"><span style="color:var(--neon-cyan)">Admin:</span> admin@racing.com / password</p>
                    <p class="small mb-0"><span style="color:var(--racing-orange)">Racer:</span> racer1@racing.com / password</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extra-js')
<script>
document.getElementById('togglePwd').addEventListener('click', function () {
    const pwd = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');
    if (pwd.type === 'password') {
        pwd.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        pwd.type = 'password';
        icon.className = 'bi bi-eye';
    }
});
</script>
@endsection
