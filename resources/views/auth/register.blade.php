@extends('layouts.app')
@section('title', 'Register')

@section('content')
<div class="min-vh-100 d-flex align-items-center py-5"
     style="background: radial-gradient(ellipse at top, #0a1a1a 0%, var(--dark-bg) 60%);">
    <div class="container" style="max-width:680px">

        <div class="text-center mb-4">
            <i class="bi bi-person-badge" style="font-size:2.5rem;color:var(--neon-cyan)"></i>
            <h1 class="section-title mt-2">JOIN THE CIRCUIT</h1>
            <p class="text-muted small">Create your racer profile</p>
        </div>

        <div class="card shadow-lg">
            <div class="card-header py-3 text-center">
                <span class="text-white-50 fs-6">RACER REGISTRATION</span>
            </div>
            <div class="card-body p-4">

                @if($errors->any())
                <div class="alert alert-racing py-2 mb-3 small">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form method="POST" action="{{ route('register.post') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" id="name" name="name" class="form-control"
                                   value="{{ old('name') }}" placeholder="John Racer" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" id="email" name="email" class="form-control"
                                   value="{{ old('email') }}" placeholder="you@email.com" required>
                        </div>
                        <div class="col-md-6">
                            <label for="password" class="form-label">Password *</label>
                            <input type="password" id="password" name="password" class="form-control"
                                   placeholder="Min 6 characters" required>
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Confirm Password *</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="form-control" placeholder="Repeat password" required>
                        </div>
                        <div class="col-md-6">
                            <label for="mobile" class="form-label">Mobile</label>
                            <input type="text" id="mobile" name="mobile" class="form-control"
                                   value="{{ old('mobile') }}" placeholder="+91 9999999999">
                        </div>
                        <div class="col-md-6">
                            <label for="gender" class="form-label">Gender</label>
                            <select id="gender" name="gender" class="form-select">
                                <option value="">Select gender</option>
                                <option value="Male"   {{ old('gender')=='Male'  ?'selected':'' }}>Male</option>
                                <option value="Female" {{ old('gender')=='Female'?'selected':'' }}>Female</option>
                                <option value="Other"  {{ old('gender')=='Other' ?'selected':'' }}>Other</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="date_of_birth" class="form-label">Date of Birth</label>
                            <input type="date" id="date_of_birth" name="date_of_birth" class="form-control"
                                   value="{{ old('date_of_birth') }}">
                        </div>
                        <div class="col-md-6">
                            <label for="preferred_racing_category_id" class="form-label">Preferred Racing Category</label>
                            <select id="preferred_racing_category_id" name="preferred_racing_category_id" class="form-select">
                                <option value="">Any category</option>
                                @foreach($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ old('preferred_racing_category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->category_name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="address" class="form-label">Address</label>
                            <textarea id="address" name="address" class="form-control" rows="2"
                                      placeholder="Your address...">{{ old('address') }}</textarea>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-3">
                        <button type="submit" class="btn btn-cyan flex-grow-1 py-2">
                            <i class="bi bi-person-plus me-2"></i>Create Account
                        </button>
                        <a href="{{ route('login') }}" class="btn btn-outline-racing py-2">Already registered?</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
