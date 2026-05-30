@extends('layouts.app')

@section('title', 'Projects')

@section('content')

{{-- ===== PAGE HEADER ===== --}}
<section class="py-5 mt-2" style="border-bottom: 1px solid var(--border)">
    <div class="container">
        <p class="section-eyebrow mb-1">My Work</p>
        <h1 class="section-title mb-0">Projects & Gallery</h1>
    </div>
</section>

{{-- ===== PROJECT GRID ===== --}}
<section class="section-py">
    <div class="container">

        {{-- Filter Tabs --}}
        <div class="d-flex gap-2 mb-5 flex-wrap">
            <button class="btn btn-primary btn-sm px-3 filter-btn active" data-filter="all">All</button>
            <button class="btn btn-outline-primary btn-sm px-3 filter-btn" data-filter="web">Web App</button>
            <button class="btn btn-outline-primary btn-sm px-3 filter-btn" data-filter="api">API / Backend</button>
            <button class="btn btn-outline-primary btn-sm px-3 filter-btn" data-filter="ui">UI / Design</button>
        </div>

        <div class="row g-4" id="projectGrid">

            @php
            $projects = [
                [
                    'emoji'   => '🛒',
                    'tag'     => 'Web App',
                    'filter'  => 'web',
                    'title'   => 'E-Commerce Platform',
                    'desc'    => 'A fully featured online store built with Laravel. Includes product management, shopping cart, Stripe payments, and an admin dashboard.',
                    'stack'   => ['Laravel', 'MySQL', 'Bootstrap', 'Stripe'],
                    'github'  => '#',
                    'live'    => '#',
                ],
                [
                    'emoji'   => '📋',
                    'tag'     => 'Web App',
                    'filter'  => 'web',
                    'title'   => 'Task Manager',
                    'desc'    => 'Kanban-style project management tool with real-time drag-and-drop, team collaboration, and deadline tracking.',
                    'stack'   => ['Vue.js', 'Laravel API', 'PostgreSQL'],
                    'github'  => '#',
                    'live'    => '#',
                ],
                [
                    'emoji'   => '🔌',
                    'tag'     => 'API / Backend',
                    'filter'  => 'api',
                    'title'   => 'RESTful Blog API',
                    'desc'    => 'Scalable REST API for a blogging platform. Features JWT auth, rate limiting, pagination, and full CRUD for posts and comments.',
                    'stack'   => ['Laravel', 'Sanctum', 'MySQL'],
                    'github'  => '#',
                    'live'    => '#',
                ],
                [
                    'emoji'   => '📰',
                    'tag'     => 'Web App',
                    'filter'  => 'web',
                    'title'   => 'Blog CMS',
                    'desc'    => 'Custom content management system with TinyMCE rich editor, category management, tags, and SEO meta fields.',
                    'stack'   => ['Laravel', 'TinyMCE', 'Bootstrap'],
                    'github'  => '#',
                    'live'    => '#',
                ],
                [
                    'emoji'   => '🎨',
                    'tag'     => 'UI / Design',
                    'filter'  => 'ui',
                    'title'   => 'Design System',
                    'desc'    => 'A component library and design system built for consistent UI development across projects. Dark-mode first.',
                    'stack'   => ['HTML', 'CSS', 'JavaScript'],
                    'github'  => '#',
                    'live'    => '#',
                ],
                [
                    'emoji'   => '📊',
                    'tag'     => 'API / Backend',
                    'filter'  => 'api',
                    'title'   => 'Analytics Dashboard',
                    'desc'    => 'Real-time data dashboard pulling from multiple APIs. Charts, graphs, and custom date-range filtering.',
                    'stack'   => ['Laravel', 'Chart.js', 'Vue.js'],
                    'github'  => '#',
                    'live'    => '#',
                ],
            ];
            @endphp

            @foreach($projects as $project)
            <div class="col-md-6 col-lg-4 project-item" data-filter="{{ $project['filter'] }}">
                <div class="project-card h-100">
                    <div class="project-img fs-1">{{ $project['emoji'] }}</div>
                    <div class="project-body d-flex flex-column h-100">
                        <span class="project-tag">{{ $project['tag'] }}</span>
                        <h5 class="mb-2">{{ $project['title'] }}</h5>
                        <p class="text-muted small flex-grow-1">{{ $project['desc'] }}</p>

                        {{-- Tech Stack --}}
                        <div class="d-flex flex-wrap gap-1 mb-3">
                            @foreach($project['stack'] as $tech)
                                <span class="badge" style="background:rgba(212,168,67,0.12); color:var(--gold); font-weight:400; font-size:0.7rem;">
                                    {{ $tech }}
                                </span>
                            @endforeach
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ $project['github'] }}" class="btn btn-sm btn-outline-primary flex-fill">
                                <i class="bi bi-github me-1"></i>Code
                            </a>
                            <a href="{{ $project['live'] }}" class="btn btn-sm btn-primary flex-fill">
                                <i class="bi bi-box-arrow-up-right me-1"></i>Live
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Simple filter
    const btns = document.querySelectorAll('.filter-btn');
    const items = document.querySelectorAll('.project-item');

    btns.forEach(btn => {
        btn.addEventListener('click', () => {
            btns.forEach(b => b.classList.replace('btn-primary','btn-outline-primary'));
            btn.classList.replace('btn-outline-primary','btn-primary');

            const filter = btn.dataset.filter;
            items.forEach(item => {
                item.style.display = (filter === 'all' || item.dataset.filter === filter) ? '' : 'none';
            });
        });
    });
</script>
@endpush
