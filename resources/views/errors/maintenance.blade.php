@extends('layouts.app')

@section('content')
    <div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center bg-black text-center">
        <div class="p-5 rounded-4 shadow-lg border border-danger border-opacity-25"
            style="background: rgba(20, 20, 20, 0.8); backdrop-filter: blur(10px); max-width: 600px;">
            <div class="mb-4">
                <i class="bi bi-cone-striped text-danger"
                    style="font-size: 5rem; text-shadow: 0 0 20px rgba(255,0,0,0.5);"></i>
            </div>
            <h1 class="display-3 fw-bold text-uppercase ls-1 mb-3">Under <span class="text-danger">Maintenance</span></h1>
            <p class="lead text-white-50 mb-5 pb-3 border-bottom border-dark">
                We're currently fine-tuning the rhythm. We'll be back online with smoother beats very soon!
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="mailto:{{ $settings['contact_email'] ?? 'admin@sound.com' }}"
                    class="btn btn-outline-light rounded-pill px-4">
                    <i class="bi bi-envelope me-2"></i> Contact Us
                </a>
                @if(auth()->check() && auth()->user()->role == 1)
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-danger rounded-pill px-4">
                        Go to Dashboard <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                @endif
            </div>
            <div class="mt-5 text-white-25 small">
                &copy; {{ date('Y') }} {{ $settings['site_title'] ?? 'SOUND' }} Group
            </div>
        </div>
    </div>
@endsection