@extends('layouts.app')

@section('title', $song->title)

@section('content')
    <div class="container-fluid bg-black min-vh-100 py-5">
        <div class="container">
            <div class="row justify-content-center">
                <!-- Music Player Section -->
                <div class="col-lg-8">
                    <div class="row mb-4">
                        <div class="col-md-5">
                            <div class="cover-art-wrapper shadow-lg border border-danger rounded overflow-hidden">
                                <img src="{{ asset('uploads/music/' . $song->thumbnail) }}" class="img-fluid w-100 h-100"
                                    style="object-fit: cover; aspect-ratio: 1/1;" alt="{{ $song->title }}">
                            </div>
                        </div>
                        <div class="col-md-7 d-flex flex-column justify-content-center">
                            <div class="p-4 rounded border border-secondary bg-dark shadow-sm h-100">
                                <div class="mb-4">
                                    <h1 class="fw-bold text-white text-uppercase mb-1 display-5">{{ $song->title }}</h1>
                                    <a href="#"
                                        class="text-danger text-decoration-none fs-4 fw-bold">{{ $song->artist->name ?? 'Unknown Artist' }}</a>
                                </div>

                                <div class="player-container rounded overflow-hidden border border-danger bg-black"
                                    style="min-height: 80px;">
                                    {!! $song->embed_code !!}
                                </div>
                                <p class="text-white-50 mt-3 small"><i class="bi bi-info-circle me-1"></i> Use the player
                                    above to start listening.</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 rounded border border-secondary bg-dark shadow-sm mb-4">
                        <div class="row text-white-50 g-3">
                            <div class="col-6 col-md-3">
                                <span class="d-block text-secondary small text-uppercase fw-bold ls-1">Album</span>
                                <span class="text-white">{{ $song->album->name ?? 'Single' }}</span>
                            </div>
                            <div class="col-6 col-md-3">
                                <span class="d-block text-secondary small text-uppercase fw-bold ls-1">Year</span>
                                <span class="text-white">{{ $song->year }}</span>
                            </div>
                            <div class="col-6 col-md-3">
                                <span class="d-block text-secondary small text-uppercase fw-bold ls-1">Genre</span>
                                <span class="text-white">{{ $song->genre->name ?? 'Generic' }}</span>
                            </div>
                            <div class="col-6 col-md-3 text-end">
                                <span class="badge bg-danger fs-6">{{ $song->language->name ?? 'N/A' }}</span>
                            </div>
                        </div>

                        <div class="bg-black p-3 rounded border border-dark mt-4">
                            <h6 class="text-danger text-uppercase mb-2 small fw-bold">Description</h6>
                            <p class="text-white-50 m-0 small">
                                {{ $song->description ?: 'No description available for this track.' }}</p>
                        </div>
                    </div>

                    <!-- Reviews Section -->
                    <div class="mt-5 p-4 bg-dark rounded border border-secondary shadow-sm">
                        <h4 class="mb-4 text-white border-start border-danger border-4 ps-3">User Reviews</h4>

                        <form action="{{ route('user.review.store') }}" method="POST" class="mb-5">
                            @csrf
                            <input type="hidden" name="music_id" value="{{ $song->id }}">
                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <label class="text-white-50 form-label">Rating</label>
                                    <select name="rating" class="form-select bg-black text-white border-secondary">
                                        <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                                        <option value="4">⭐⭐⭐⭐ (4)</option>
                                        <option value="3">⭐⭐⭐ (3)</option>
                                        <option value="2">⭐⭐ (2)</option>
                                        <option value="1">⭐ (1)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="text-white-50 form-label">Your Review</label>
                                <textarea name="comment" class="form-control bg-black text-white border-secondary" rows="3"
                                    placeholder="Share your thoughts on this track..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger fw-bold text-uppercase px-4">Post Review</button>
                        </form>

                        <!-- List of Reviews -->
                        <div class="border-top border-secondary pt-4">
                            @forelse($song->reviews as $review)
                                <div class="mb-4 pb-3 border-bottom border-dark">
                                    <div class="d-flex justify-content-between mb-2">
                                        <div class="d-flex align-items-center">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($review->user->name) }}&background=dc3545&color=fff&size=32"
                                                class="rounded-circle me-2" width="32" height="32">
                                            <span class="text-white fw-bold">{{ $review->user->name }}</span>
                                        </div>
                                        <span class="text-warning small">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                                            @endfor
                                        </span>
                                    </div>
                                    <p class="text-white-50 mb-1 small">{{ $review->comment }}</p>
                                    <small class="text-secondary">{{ $review->created_at->diffForHumans() }}</small>
                                </div>
                            @empty
                                <p class="text-white-50 small fst-italic">No reviews yet. Be the first to review!</p>
                            @endforelse
                        </div>
                    </div>

                </div>

                <!-- Sidebar (Related / Trending) -->
                <div class="col-lg-4 mt-5 mt-lg-0">
                    <div class="bg-dark p-3 rounded border border-secondary shadow-sm">
                        <h5 class="text-white mb-4 border-bottom border-secondary pb-2">Up Next</h5>
                        @forelse($relatedSongs as $related)
                            <a href="{{ route('user.play', $related->id) }}"
                                class="text-decoration-none d-flex align-items-center mb-3 p-2 rounded hover-bg-black transition">
                                <img src="{{ asset('uploads/music/' . $related->thumbnail) }}" class="rounded me-3"
                                    style="width: 50px; height: 50px; object-fit: cover;">
                                <div>
                                    <h6 class="text-white m-0 small fw-bold">{{ $related->title }}</h6>
                                    <small class="text-danger x-small">{{ $related->artist->name ?? 'Unknown' }}</small>
                                </div>
                            </a>
                        @empty
                            <p class="text-white-50 small">No related tracks found.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .hover-bg-black:hover {
            background-color: #000;
            cursor: pointer;
        }

        .transition {
            transition: all 0.3s;
        }
    </style>
@endsection