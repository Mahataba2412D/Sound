@props(['video'])

<div class="col">
    <div class="card h-100 bg-dark text-white border border-secondary shadow video-card">
        <a href="{{ route('user.video.show', $video->id) }}" class="text-decoration-none text-white">
            <div class="position-relative">
                <!-- Thumbnail -->
                <img src="{{ asset('uploads/videos/' . $video->thumbnail) }}" class="card-img-top"
                    alt="{{ $video->title }}" style="height: 200px; object-fit: cover;">
                <div class="play-icon position-absolute top-50 start-50 translate-middle"
                    style="opacity: 0.8; transition: 0.3s;">
                    <i class="bi bi-play-circle-fill display-4 text-danger bg-white rounded-circle"></i>
                </div>
            </div>
            <div class="card-body">
                <h5 class="card-title text-truncate fw-bold">{{ $video->title }}</h5>
                <p class="card-text text-white-50 small mb-1">{{ $video->artist->name ?? 'Unknown Artist' }}</p>
                <div class="d-flex justify-content-between small text-secondary">
                    <span>{{ $video->language->name ?? 'N/A' }}</span>
                    <span>{{ $video->year }}</span>
                </div>
            </div>
        </a>
    </div>
</div>

<style>
    .video-card:hover {
        transform: translateY(-3px);
        border-color: #ff0000 !important;
        transition: 0.3s;
    }

    .video-card:hover .play-icon {
        transform: translate(-50%, -50%) scale(1.1);
        opacity: 1;
    }
</style>