@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="dashboard-page">
    <div class="container">

        {{-- Welcome Header --}}
        <div class="d-flex align-items-center gap-4 mb-5">
            <div class="profile-avatar-lg">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div>
                <p class="section-eyebrow mb-0">Welcome back</p>
                <h2 class="mb-0">{{ Auth::user()->name }}</h2>
                <p class="text-muted small mb-0">{{ Auth::user()->email }}</p>
            </div>
        </div>

        {{-- Stats Row --}}
        <div class="row g-3 mb-5">
            @foreach([
                ['bi-folder2-open', '6',     'Projects',    'View all work'],
                ['bi-eye',          '1.2k',  'Profile Views','This month'],
                ['bi-chat-dots',    '3',     'Messages',    'Unread'],
                ['bi-star',         '20+',   'GitHub Stars','Total'],
            ] as [$icon, $num, $label, $sub])
            <div class="col-sm-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi {{ $icon }}"></i></div>
                    <div class="stat-number">{{ $num }}</div>
                    <div class="stat-label">{{ $label }}</div>
                    <div class="small text-muted mt-1">{{ $sub }}</div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="row g-4">

            {{-- Profile Info --}}
            <div class="col-lg-5">
                <div class="info-box h-100">
                    <h5 class="mb-4 d-flex align-items-center gap-2">
                        <i class="bi bi-person-circle text-gold"></i> Profile Information
                    </h5>
                    <div class="info-row">
                        <span class="info-label">Full Name</span>
                        <span class="info-value">{{ Auth::user()->name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email</span>
                        <span class="info-value">{{ Auth::user()->email }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Member Since</span>
                        <span class="info-value">{{ Auth::user()->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Role</span>
                        <span class="info-value"><span class="badge" style="background:rgba(212,168,67,0.15);color:var(--gold);">Portfolio Owner</span></span>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <a href="{{ route('about') }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-pencil me-1"></i>Edit About
                        </a>
                        <a href="{{ route('projects') }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-grid me-1"></i>Manage Projects
                        </a>
                    </div>
                </div>
            </div>

            {{-- About / Skills Snapshot --}}
            <div class="col-lg-7">
                <div class="info-box h-100">
                    <h5 class="mb-4 d-flex align-items-center gap-2">
                        <i class="bi bi-lightning text-gold"></i> Skills Snapshot
                    </h5>
                    @foreach([
                        ['PHP / Laravel', 90], ['JavaScript / Vue.js', 80],
                        ['Bootstrap / CSS', 95], ['MySQL', 85],
                    ] as [$name, $pct])
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="small">{{ $name }}</span>
                            <span class="small text-gold">{{ $pct }}%</span>
                        </div>
                        <div class="progress" style="height:5px;background:var(--navy);">
                            <div class="progress-bar" style="width:{{ $pct }}%;background:var(--gold);border-radius:3px;"></div>
                        </div>
                    </div>
                    @endforeach

                    <hr style="border-color:var(--border)">

                    <h6 class="mb-3 mt-3">Projects</h6>
                    <div class="row g-2">
                        @foreach(['E-Commerce Platform','Task Manager','Blog CMS'] as $p)
                        <div class="col-12">
                            <div class="d-flex align-items-center gap-2 p-2 rounded" style="background:var(--navy);">
                                <i class="bi bi-folder text-gold"></i>
                                <span class="small">{{ $p }}</span>
                                <a href="{{ route('projects') }}" class="ms-auto small text-gold">View →</a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>

        {{-- Profile Banner --}}
        <div class="mt-4 rounded-3 p-5 text-center" style="background:linear-gradient(135deg,var(--navy-card),var(--navy-mid));border:1px solid var(--border);">
            <h4 class="mb-2">Your Portfolio is Live 🎉</h4>
            <p class="text-muted mb-4">Share your portfolio with the world.</p>
            <a href="{{ route('home') }}" class="btn btn-primary px-4">
                <i class="bi bi-box-arrow-up-right me-2"></i>View Public Portfolio
            </a>
        </div>

    </div>
</div>

@endsection
