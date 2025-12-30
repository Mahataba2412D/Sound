<div class="col">
    <div class="card h-100 music-card text-white overflow-hidden position-relative rounded-3"
        style="background: #1a1a1a; border: 1px solid #333;">
        @if($item->is_latest ?? false)
            <div class="new-badge"
                style="position: absolute; top: 10px; right: 10px; background: #ff0000; padding: 2px 8px; font-size: 12px; border-radius: 4px; z-index: 10;">
                NEW</div>
        @endif

        <img src="{{ asset('uploads/music/' . $item->thumbnail) }}" class="card-img-top" alt="{{ $item->title }}"
            style="height: 200px; object-fit: cover;">

        <div class="card-body p-3">
            <h6 class="card-title mb-1 text-truncate fw-bold">{{ $item->title }}</h6>
            <small class="text-danger d-block mb-2">{{ $item->artist->name ?? 'Unknown Artist' }}</small>

            <div class="d-flex justify-content-between align-items-center text-white-50 small mb-3">
                <span>{{ $item->language->name ?? 'N/A' }}</span>
                <span>{{ $item->year }}</span>
            </div>

            <a href="{{ route('user.play', $item->id) }}" class="btn btn-sm btn-danger w-100 fw-bold rounded-pill">PLAY
                NOW</a>
        </div>
    </div>
</div>