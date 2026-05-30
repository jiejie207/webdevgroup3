@extends('layouts.app')

@section('title', 'Contact')

@section('content')

{{-- ===== PAGE HEADER ===== --}}
<section class="py-5 mt-2" style="border-bottom: 1px solid var(--border)">
    <div class="container">
        <p class="section-eyebrow mb-1">Say Hello</p>
        <h1 class="section-title mb-0">Contact Me</h1>
    </div>
</section>

<section class="section-py">
    <div class="container">
        <div class="row g-5">

            {{-- Contact Info --}}
            <div class="col-lg-4">
                <h5 class="mb-4">Get In Touch</h5>
                <p class="text-muted mb-4">
                    I'm always open to discussing new projects, creative ideas, or opportunities
                    to be part of your vision. Feel free to reach out!
                </p>

                <div class="d-flex flex-column gap-3">
                    <div class="info-box d-flex align-items-center gap-3">
                        <div style="width:44px;height:44px;background:rgba(212,168,67,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-envelope text-gold fs-5"></i>
                        </div>
                        <div>
                            <div class="small info-label">Email</div>
                            <div class="small">alex@example.com</div>
                        </div>
                    </div>
                    <div class="info-box d-flex align-items-center gap-3">
                        <div style="width:44px;height:44px;background:rgba(212,168,67,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-geo-alt text-gold fs-5"></i>
                        </div>
                        <div>
                            <div class="small info-label">Location</div>
                            <div class="small">Angeles City, Philippines</div>
                        </div>
                    </div>
                    <div class="info-box d-flex align-items-center gap-3">
                        <div style="width:44px;height:44px;background:rgba(212,168,67,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-github text-gold fs-5"></i>
                        </div>
                        <div>
                            <div class="small info-label">GitHub</div>
                            <div class="small">github.com/alexsantos</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Contact Form --}}
            <div class="col-lg-8">
                <div class="info-box">
                    <h5 class="mb-4">Send a Message</h5>

                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.send') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Your Name</label>
                                <input
                                    type="text"
                                    name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Juan dela Cruz"
                                    value="{{ old('name') }}"
                                    required
                                >
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Email Address</label>
                                <input
                                    type="email"
                                    name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="juan@example.com"
                                    value="{{ old('email') }}"
                                    required
                                >
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Subject</label>
                                <input
                                    type="text"
                                    name="subject"
                                    class="form-control @error('subject') is-invalid @enderror"
                                    placeholder="Project Inquiry"
                                    value="{{ old('subject') }}"
                                    required
                                >
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Message</label>
                                <textarea
                                    name="message"
                                    rows="5"
                                    class="form-control @error('message') is-invalid @enderror"
                                    placeholder="Hi Alex, I'd like to discuss..."
                                    required
                                >{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary px-5 py-2">
                                    Send Message <i class="bi bi-send ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
