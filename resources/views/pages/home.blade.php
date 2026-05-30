@extends('layouts.app')

@section('title', 'Home')

@section('content')

{{-- ===== HERO ===== --}}
<section class="hero">
    <div class="hero-grid"></div>
    <div class="container position-relative">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <p class="hero-eyebrow mb-0">Welcome to my Portfolio</p>
                <h1>
                    Hi, I'm <span class="highlight">Alex Santos</span><br>
                    Full-Stack Developer
                </h1>
                <p class="hero-sub mb-4">
                    I craft elegant, performant web applications with clean code and thoughtful UX.
                    Passionate about Laravel, Vue.js, and building products people love.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('projects') }}" class="btn btn-primary px-4 py-2">
                        View My Work <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-primary px-4 py-2">
                        Get In Touch
                    </a>
                </div>

                <div class="d-flex gap-4 mt-5">
                    <div>
                        <div class="fs-3 fw-bold text-gold">3+</div>
                        <div class="small text-muted">Years Exp.</div>
                    </div>
                    <div class="border-start border-secondary ps-4">
                        <div class="fs-3 fw-bold text-gold">20+</div>
                        <div class="small text-muted">Projects Done</div>
                    </div>
                    <div class="border-start border-secondary ps-4">
                        <div class="fs-3 fw-bold text-gold">10+</div>
                        <div class="small text-muted">Happy Clients</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 d-none d-lg-block">
                <div class="hero-avatar-wrapper">
                    <div class="hero-avatar-ring"></div>
                    <img
                        src="https://ui-avatars.com/api/?name=Alex+Santos&size=320&background=1a2235&color=d4a843&font-size=0.33&bold=true"
                        alt="Alex Santos"
                        class="hero-avatar"
                    >
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== FEATURED SKILLS ===== --}}
<section class="section-py section-alt">
    <div class="container">
        <div class="text-center mb-5">
            <p class="section-eyebrow">What I Do</p>
            <h2 class="section-title">Core Technologies</h2>
            <div class="section-divider mx-auto"></div>
        </div>
        <div class="row g-3 justify-content-center">
            @foreach([
                ['bi-filetype-php',  'PHP / Laravel'],
                ['bi-filetype-js',   'JavaScript / Vue'],
                ['bi-database',      'MySQL / Redis'],
                ['bi-git',           'Git & DevOps'],
                ['bi-bootstrap',     'Bootstrap / Tailwind'],
                ['bi-server',        'REST APIs'],
            ] as $skill)
            <div class="col-auto">
                <div class="skill-badge">
                    <i class="bi {{ $skill[0] }}"></i>
                    {{ $skill[1] }}
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== FEATURED PROJECTS ===== --}}
<section class="section-py">
    <div class="container">
        <div class="row align-items-end mb-5">
            <div class="col">
                <p class="section-eyebrow">Portfolio</p>
                <h2 class="section-title mb-0">Featured Projects</h2>
                <div class="section-divider mb-0"></div>
            </div>
            <div class="col-auto">
                <a href="{{ route('projects') }}" class="btn btn-outline-primary">
                    All Projects <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            @foreach([
                ['🛒', 'E-Commerce Platform',   'Laravel',  'Full-featured online store with cart, payments, and admin panel.'],
                ['📋', 'Task Management App',   'Vue + API', 'Kanban-style project tracker with real-time collaboration.'],
                ['📰', 'Blog CMS',              'Laravel',  'Custom content management system with rich text editor.'],
            ] as $project)
            <div class="col-md-4">
                <div class="project-card h-100">
                    <div class="project-img">{{ $project[0] }}</div>
                    <div class="project-body">
                        <span class="project-tag">{{ $project[2] }}</span>
                        <h5 class="mb-2">{{ $project[1] }}</h5>
                        <p class="text-muted small mb-3">{{ $project[3] }}</p>
                        <a href="{{ route('projects') }}" class="btn btn-sm btn-outline-primary">
                            View Details <i class="bi bi-arrow-up-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== CTA ===== --}}
<section class="section-py section-alt">
    <div class="container text-center">
        <h2 class="section-title mb-3">Let's Work Together</h2>
        <p class="text-muted mb-4 mx-auto" style="max-width:500px">
            I'm currently open to freelance projects and full-time opportunities.
            Have a project in mind? Let's talk.
        </p>
        <a href="{{ route('contact') }}" class="btn btn-primary btn-lg px-5">
            Start a Conversation <i class="bi bi-chat-dots ms-2"></i>
        </a>
    </div>
</section>

@endsection
