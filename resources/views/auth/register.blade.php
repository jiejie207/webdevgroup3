@extends('layouts.app')

@section('title', 'Register')

@section('content')

<div class="auth-page">
    <div class="auth-card">

        <div class="auth-logo mb-1">Portfolio</div>
        <p class="text-center text-muted small mb-4">Create your portfolio account</p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text" style="background:var(--navy-card);border-color:var(--border);">
                        <i class="bi bi-person text-gold"></i>
                    </span>
                    <input
                        type="text"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="Alex Santos"
                        value="{{ old('name') }}"
                        required autofocus
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text" style="background:var(--navy-card);border-color:var(--border);">
                        <i class="bi bi-envelope text-gold"></i>
                    </span>
                    <input
                        type="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="you@example.com"
                        value="{{ old('email') }}"
                        required
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text" style="background:var(--navy-card);border-color:var(--border);">
                        <i class="bi bi-lock text-gold"></i>
                    </span>
                    <input
                        type="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Minimum 8 characters"
                        required
                    >
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Confirm Password</label>
                <div class="input-group">
                    <span class="input-group-text" style="background:var(--navy-card);border-color:var(--border);">
                        <i class="bi bi-shield-lock text-gold"></i>
                    </span>
                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Repeat password"
                        required
                    >
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 mb-3">
                <i class="bi bi-person-plus me-2"></i>Create Account
            </button>

            <p class="text-center text-muted small mb-0">
                Already have an account?
                <a href="{{ route('login') }}" class="text-gold">Sign in</a>
            </p>
        </form>

    </div>
</div>

@endsection
