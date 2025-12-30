@extends('layouts.app')

@section('title', 'Video Library')

@section('content')
    <div class="container-fluid bg-black text-white min-vh-100 py-5">
        <div class="container">
            <!-- Header -->
            <h1 class="fw-bold text-uppercase mb-5 border-bottom border-danger pb-3">Video <span
                    class="text-danger">Gallery</span></h1>

            <!-- Search Bar -->
            <form action="{{ route('user.videos.index') }}" method="GET" class="mb-5">
                <div class="input-group">
                    <input type="text" name="search"
                        class="form-control bg-dark text-white border-secondary form-control-lg"
                        placeholder="Search videos..." value="{{ request('search') }}">
                    <button class="btn btn-danger px-4" type="submit">SEARCH</button>
                </div>
            </form>

            <!-- Videos Grid -->
            <div class="row row-cols-1 row-cols-md-3 g-4">
                @forelse($videos as $video)
                    <div class="col">
                        <div class="card h-100 bg-dark text-white border border-secondary shadow video-card">
                            <a href="{{ route('user.video.show', $video->id) }}" class="text-decoration-none text-white">
                                <div class="position-relative">
                                    <!-- Thumbnail Placeholder or Real Image -->
                                    <img src="{{ asset('uploads/videos/' . $video->thumbnail) }}" class="card-img-top"
                                        alt="{{ $video->title }}" style="height: 200px; object-fit: cover;">
                                    <div class="play-icon position-absolute top-50 start-50 translate-middle">
                                        <i class="bi bi-play-circle-fill display-4 text-danger bg-white rounded-circle"></i>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title text-truncate fw-bold">{{ $video->title }}</h5>
                                    <p class="card-text text-white-50 small mb-1">{{ $video->artist->name ?? 'Unknown Artist' }}
                                    </p>
                                    <div class="d-flex justify-content-between small text-secondary">
                                        <span>{{ $video->language->name ?? 'N/A' }}</span>
                                        <span>{{ $video->year }}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <h4 class="text-white-50">No videos found.</h4>
                    </div>
                @endforelse
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $videos->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    <style>
        .video-card:hover {
            transform: translateY(-3px);
            border-color: #ff0000 !important;
            transition: 0.3s;
        }

        .play-icon {
            opacity: 0.8;
            transition: 0.3s;
        }

        .video-card:hover .play-icon {
            transform: translate(-50%, -50%) scale(1.1);
            opacity: 1;
        }
    </style>
@endsection