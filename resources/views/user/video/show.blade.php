@extends('layouts.app')

@section('title', $video->title)

@section('content')
    <div class="container-fluid bg-black min-vh-100 py-5">
        <div class="container">
            <div class="row justify-content-center">
                <!-- Video Player Section -->
                <div class="col-lg-8">
                    <div class="ratio ratio-16x9 shadow-lg border border-danger mb-4 bg-dark rounded overflow-hidden position-relative"
                        style="box-shadow: 0 0 30px rgba(220, 53, 69, 0.2) !important;">
                        {!! $video->embed_code !!}
                    </div>

                    <div class="p-4 rounded border border-secondary bg-dark shadow-sm">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h1 class="fw-bold text-white text-uppercase mb-1">{{ $video->title }}</h1>
                                <span class="text-danger fs-5 fw-bold">{{ $video->artist->name ?? 'Unknown Artist' }}</span>
                            </div>
                            <span class="badge bg-danger fs-6">{{ $video->language->name ?? 'N/A' }}</span>
                        </div>

                        <div class="row text-white-50 mt-4 mb-4 g-3">
                            <div class="col-6 col-md-3">
                                <span class="d-block text-secondary small text-uppercase ls-1">Genre</span>
                                <span class="text-white">{{ $video->genre->name ?? 'Generic' }}</span>
                            </div>
                            <div class="col-6 col-md-3">
                                <span class="d-block text-secondary small text-uppercase ls-1">Year</span>
                                <span class="text-white">{{ $video->year }}</span>
                            </div>
                        </div>

                        <div class="bg-black p-3 rounded border border-dark mb-3">
                            <h6 class="text-danger text-uppercase mb-2 small fw-bold ls-1">Description</h6>
                            <p class="text-white-50 m-0 small">{{ $video->description }}</p>
                        </div>
                    </div>

                    <!-- Reviews Section -->
                    <div class="mt-5 p-4 bg-dark rounded border border-secondary shadow-sm">
                        <h4 class="mb-4 text-white border-start border-danger border-4 ps-3 text-uppercase">User Reviews
                        </h4>

                        <form action="{{ route('user.review.store') }}" method="POST" class="mb-5">
                            @csrf
                            <input type="hidden" name="video_id" value="{{ $video->id }}">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="text-white-50 form-label small fw-bold">RATING</label>
                                    <select name="rating" class="form-select bg-black text-white border-secondary">
                                        <option value="5">⭐⭐⭐⭐⭐ (5/5)</option>
                                        <option value="4">⭐⭐⭐⭐ (4/5)</option>
                                        <option value="3">⭐⭐⭐ (3/5)</option>
                                        <option value="2">⭐⭐ (2/5)</option>
                                        <option value="1">⭐ (1/5)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="text-white-50 form-label small fw-bold">YOUR THOUGHTS</label>
                                <textarea name="comment" class="form-control bg-black text-white border-secondary" rows="3"
                                    placeholder="What do you think about this video?"></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger fw-bold text-uppercase px-4 py-2">Submit
                                Review</button>
                        </form>

                        <!-- List of Reviews -->
                        <div class="border-top border-secondary pt-4">
                            @forelse($video->reviews as $review)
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
                                    <small class="text-secondary x-small">{{ $review->created_at->diffForHumans() }}</small>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <i class="bi bi-chat-dots-fill display-4 text-secondary opacity-25"></i>
                                    <p class="text-white-50 small mt-3">No one has reviewed this video yet. Be the first!</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>

                <!-- Sidebar (Related Videos) -->
                <div class="col-lg-4 mt-5 mt-lg-0">
                    <div class="bg-dark p-3 rounded border border-secondary shadow-sm">
                        <h5 class="text-white mb-4 border-bottom border-danger pb-2 text-uppercase ls-1">Recommendations
                        </h5>
                        @forelse($relatedVideos as $related)
                            <a href="{{ route('user.video.show', $related->id) }}"
                                class="text-decoration-none d-flex align-items-center mb-3 p-2 rounded transition hover-bg-black">
                                <img src="{{ asset('uploads/videos/' . $related->thumbnail) }}"
                                    class="rounded me-3 border border-secondary"
                                    style="width: 80px; height: 50px; object-fit: cover;">
                                <div>
                                    <h6 class="text-white m-0 small fw-bold">{{ Str::limit($related->title, 40) }}</h6>
                                    <small class="text-danger x-small">{{ $related->artist->name ?? 'Unknown' }}</small>
                                </div>
                            </a>
                        @empty
                            <p class="text-white-50 small text-center py-3">No related videos found.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .hover-bg-black:hover {
            background-color: #000;
        }
    </style>
@endsection