@extends('layouts.app')

@section('title', 'Albums')

@section('content')
    <div class="container-fluid bg-black text-white min-vh-100 py-5">
        <div class="container">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-5 border-bottom border-danger pb-3">
                <h1 class="fw-bold text-uppercase">Music <span class="text-danger">Albums</span></h1>
            </div>

            <!-- Albums Grid -->
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                @forelse($albums as $album)
                    <div class="col">
                        <div class="card h-100 bg-dark text-white border border-secondary shadow hover-effect rounded-4 overflow-hidden">
                            <div class="position-relative overflow-hidden">
                                <img src="{{ asset('uploads/albums/' . $album->cover) }}" class="card-img-top"
                                    alt="{{ $album->name }}" style="height: 280px; object-fit: cover; filter: brightness(0.8);">
                                <a href="{{ route('user.albums.show', $album->id) }}"
                                    class="play-overlay d-flex justify-content-center align-items-center position-absolute top-0 start-0 w-100 h-100"
                                    style="background: rgba(0,0,0,0.6); opacity: 0; transition: 0.3s; text-decoration: none;">
                                    <div class="text-center">
                                        <i class="bi bi-disc-fill text-danger display-1 mb-2"></i>
                                        <h5 class="text-white fw-bold">VIEW TRACKS</h5>
                                    </div>
                                </a>
                            </div>
                            <div class="card-body text-center">
                                <h5 class="card-title text-truncate fw-bold mb-1">{{ $album->name }}</h5>
                                <p class="card-text text-danger mb-2 small text-uppercase">
                                    {{ $album->artist->name ?? 'Unknown Artist' }}</p>
                                <div class="badge bg-secondary rounded-pill px-3">{{ $album->year }}</div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <h3 class="text-white-50">No Albums Found</h3>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-5">
                {{ $albums->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    <style>
        .hover-effect:hover {
            transform: translateY(-10px);
            border-color: #dc3545 !important;
            transition: 0.3s ease-out;
            box-shadow: 0 10px 30px rgba(220, 53, 69, 0.2) !important;
        }

        .hover-effect:hover .play-overlay {
            opacity: 1 !important;
        }

        .hover-effect:hover img {
            transform: scale(1.1);
            transition: 0.5s ease;
        }
        
        .card-img-top {
            transition: 0.5s ease;
        }
    </style>
@endsection
