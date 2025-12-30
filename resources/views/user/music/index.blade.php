@extends('layouts.app')

@section('title', 'Music Library')

@section('content')
    <div class="container-fluid bg-black text-white min-vh-100 py-5">

        <div class="container">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-5 border-bottom border-danger pb-3">
                <h1 class="fw-bold text-uppercase">Music <span class="text-danger">Library</span></h1>
            </div>

            <!-- Search & Filter Section -->
            <div class="row mb-5">
                <div class="col-md-12">
                    <form action="{{ route('user.music.index') }}" method="GET"
                        class="p-4 bg-dark rounded border border-secondary shadow-lg">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-5">
                                <label class="form-label text-white-50">Search Music</label>
                                <input type="text" name="search" class="form-control bg-black text-white border-secondary"
                                    placeholder="Song, Artist, or Language..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label text-white-50">Category</label>
                                <select name="category_id" class="form-select bg-black text-white border-secondary">
                                    <option value="">All Categories</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-1">
                                <label class="form-label text-white-50">Year</label>
                                <input type="number" name="year" class="form-control bg-black text-white border-secondary"
                                    placeholder="YYYY" value="{{ request('year') }}">
                            </div>
                            <div class="col-md-2 d-grid">
                                <button type="submit" class="btn btn-danger fw-bold text-uppercase">Search</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Music Grid -->
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                @forelse($music as $song)
                    <div class="col">
                        <div class="card h-100 bg-dark text-white border border-secondary shadow hover-effect">
                            <div class="position-relative overflow-hidden">
                                <img src="{{ asset('uploads/music/' . $song->thumbnail) }}" class="card-img-top"
                                    alt="{{ $song->title }}" style="height: 250px; object-fit: cover; filter: brightness(0.8);">
                                <a href="{{ route('user.play', $song->id) }}"
                                    class="play-overlay d-flex justify-content-center align-items-center position-absolute top-0 start-0 w-100 h-100"
                                    style="background: rgba(0,0,0,0.6); opacity: 0; transition: 0.3s;">
                                    <i class="bi bi-play-circle-fill text-danger display-1"></i>
                                </a>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title text-truncate fw-bold mb-1">{{ $song->title }}</h5>
                                <p class="card-text text-danger mb-2 small text-uppercase">
                                    {{ $song->artist->name ?? 'Unknown Artist' }}</p>
                                <div class="d-flex justify-content-between text-white-50 small">
                                    <span>{{ $song->language->name ?? 'N/A' }}</span>
                                    <span>{{ $song->year }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <h3 class="text-white-50">No Music Found</h3>
                        <p class="text-muted">Try adjusting your search criteria.</p>
                    </div>
                @endforelse
            </div>

      
            <div class="d-flex justify-content-center mt-5">
                {{ $music->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    <style>
        .hover-effect:hover {
            transform: translateY(-5px);
            border-color: #dc3545 !important;
        }

        .hover-effect:hover .play-overlay {
            opacity: 1 !important;
        }
    </style>
@endsection