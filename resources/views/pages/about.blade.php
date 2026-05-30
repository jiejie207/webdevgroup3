@extends('layouts.app')

@section('title', 'About')

@section('content')

{{-- ===== PAGE HEADER ===== --}}
<section class="py-5 mt-2" style="border-bottom: 1px solid var(--border)">
    <div class="container">
        <p class="section-eyebrow mb-1">Get to Know Me</p>
        <h1 class="section-title mb-0">About Me</h1>
    </div>
</section>

{{-- ===== BIO SECTION ===== --}}
<section class="section-py">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-4 text-center">
                <img
                    src="https://ui-avatars.com/api/?name=Alex+Santos&size=280&background=1a2235&color=d4a843&font-size=0.33&bold=true"
                    alt="Alex Santos"
                    class="rounded-3 mb-4"
                    style="width:100%; max-width:280px; border: 1px solid var(--border)"
                >
                <div class="info-box text-start">
                    <div class="info-row">
                        <span class="info-label">Full Name</span>
                        <span class="info-value">Alex Santos</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Course</span>
                        <span class="info-value">BS Information Technology</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">School</span>
                        <span class="info-value">Polytechnic University</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Location</span>
                        <span class="info-value">Angeles City, PH</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email</span>
                        <span class="info-value">alex@example.com</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <h2 class="mb-3">I build things for the web.</h2>
                <p class="text-muted mb-3">
                    I'm a passionate full-stack developer with a focus on building clean, scalable,
                    and user-friendly web applications. Currently pursuing a degree in Information
                    Technology, I've spent the last few years honing my skills in PHP, Laravel,
                    JavaScript, and modern frontend frameworks.
                </p>
                <p class="text-muted mb-4">
                    When I'm not coding, I enjoy contributing to open-source projects, writing
                    technical blog posts, and exploring new technologies. I believe great software
                    is built at the intersection of strong engineering and thoughtful design.
                </p>

                {{-- Skills --}}
                <h5 class="mb-3">Technical Skills</h5>
                @php
                $skills = [
                    ['PHP / Laravel', 90], ['JavaScript / Vue.js', 80],
                    ['HTML & CSS / Bootstrap', 95], ['MySQL / Database Design', 85],
                    ['Git / Version Control', 88], ['REST API Development', 82],
                ];
                @endphp
                @foreach($skills as [$name, $pct])
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="small">{{ $name }}</span>
                        <span class="small text-gold">{{ $pct }}%</span>
                    </div>
                    <div class="progress" style="height:6px; background:var(--navy-card);">
                        <div class="progress-bar" role="progressbar"
                             style="width:{{ $pct }}%; background: var(--gold); border-radius:3px;"
                             aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ===== HOBBIES ===== --}}
<section class="section-py section-alt">
    <div class="container">
        <p class="section-eyebrow">Beyond Coding</p>
        <h2 class="section-title mb-1">Hobbies & Interests</h2>
        <div class="section-divider"></div>
        <div class="row g-3">
            @foreach([
                ['bi-book', 'Reading',        'Tech books, sci-fi novels, and philosophy.'],
                ['bi-camera', 'Photography',  'Urban landscapes and street photography.'],
                ['bi-controller','Gaming',    'Strategy games and indie titles.'],
                ['bi-music-note','Music',     'Playing guitar and exploring new genres.'],
            ] as [$icon, $hobby, $desc])
            <div class="col-sm-6 col-lg-3">
                <div class="info-box text-center h-100">
                    <i class="bi {{ $icon }} fs-2 text-gold mb-2 d-block"></i>
                    <h6 class="mb-1">{{ $hobby }}</h6>
                    <p class="small text-muted mb-0">{{ $desc }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== EDUCATION TIMELINE ===== --}}
<section class="section-py">
    <div class="container">
        <p class="section-eyebrow">Background</p>
        <h2 class="section-title mb-1">Short Biography</h2>
        <div class="section-divider"></div>
        <div class="row">
            <div class="col-lg-8">
                <div class="timeline">
                    @foreach([
                        ['2022 – Present', 'BS Information Technology', 'Polytechnic University of the Philippines', 'Currently in 3rd year, specializing in Web Development. Consistent Dean\'s Lister.'],
                        ['2021', 'Web Development Bootcamp', 'Online — Udemy / FreeCodeCamp', 'Completed 300+ hours of hands-on web development training covering HTML, CSS, JS, and PHP.'],
                        ['2018 – 2022', 'Senior High School', 'Holy Angel University', 'ICT Track — Web Development Strand. Graduated with honors.'],
                    ] as [$period, $title, $place, $desc])
                    <div class="timeline-item">
                        <span class="small text-gold fw-500">{{ $period }}</span>
                        <h6 class="mb-1 mt-1">{{ $title }}</h6>
                        <p class="small text-muted mb-1">{{ $place }}</p>
                        <p class="small text-muted mb-0">{{ $desc }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
