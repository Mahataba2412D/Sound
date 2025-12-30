@extends('layouts.app')

@section('content')
    <style>
        /* Flashing "NEW" Badge Animation */
        @keyframes flash {
            0% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.5;
                transform: scale(1.1);
                background-color: #ff0000;
            }

            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        .new-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #ff0000;
            color: white;
            padding: 2px 8px;
            font-size: 12px;
            font-weight: bold;
            border-radius: 5px;
            animation: flash 1s infinite;
            z-index: 10;
            box-shadow: 0 0 10px #ff0000;
        }

        .music-card {
            background: #1a1a1a;
            border: 1px solid #333;
            transition: 0.3s;
        }

        .music-card:hover {
            border-color: #ff0000;
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(255, 0, 0, 0.2);
        }

        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('{{ asset("images/banner.jpg") }}');
            background-size: cover;
            background-position: center;
            min-height: 450px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .category-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: 0.3s;
            border-radius: 15px;
        }

        .category-card:hover {
            background: #ff0000;
            transform: scale(1.05);
            border-color: #ff0000;
        }
    </style>

    <div class="container-fluid bg-black text-white py-0 min-vh-100">

        <!-- Hero Section -->
        <section class="hero-section mb-5 rounded-0 border-bottom border-danger">
            <div class="text-center container">
                <h1 class="display-2 fw-bold text-white mb-2">SOUND</h1>
                <p class="text-danger text-uppercase letter-spacing-2 fw-bold tracking-widest mb-4">Your Ultimate
                    Entertainment Hub
                </p>
                <p class="col-md-8 mx-auto text-light shadow-sm fs-5 mb-4">Stream the latest music and videos across all
                    languages including
                    Urdu, Hindi, English, and more. Modern experience, pure sound.</p>
                <div class="mt-4">
                    <a href="{{ route('user.music.index') }}"
                        class="btn btn-danger btn-lg rounded-pill px-5 fw-bold me-3">BROWSE MUSIC</a>
                    <a href="{{ route('user.videos.index') }}"
                        class="btn btn-outline-light btn-lg rounded-pill px-5 fw-bold">WATCH VIDEOS</a>
                </div>
            </div>
        </section>

        <!-- Categories Section -->
        <section class="mb-5 container">
            <div class="mb-4">
                <h3 class="border-start border-danger border-4 ps-3 text-uppercase m-0">Browse by Category</h3>
            </div>
            <div class="row row-cols-2 row-cols-md-4 row-cols-lg-6 g-3">
                @forelse($categories as $category)
                    <div class="col">
                        <a href="{{ route('user.music.index', ['category_id' => $category->id]) }}"
                            class="text-decoration-none">
                            <div class="category-card p-4 text-center">
                                <i class="bi bi-tag-fill text-danger mb-2 fs-3"></i>
                                <h6 class="text-white mb-0">{{ $category->name }}</h6>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-white-50 small">No categories available. Add them from Admin Panel.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Latest Music -->
        <section class="mb-5 container">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-dark pb-2">
                <h3 class="border-start border-danger border-4 ps-3 text-uppercase m-0">Latest Music</h3>
                <a href="{{ route('user.music.index') }}" class="text-danger text-decoration-none fw-bold small">VIEW ALL <i
                        class="bi bi-arrow-right"></i></a>
            </div>

            <div class="row row-cols-1 row-cols-md-5 g-4">
                @foreach($latestMusic as $song)
                    <div class="col">
                        <div class="card h-100 music-card text-white overflow-hidden position-relative rounded-3">
                            @if($song->is_latest)
                                <div class="new-badge">NEW</div>
                            @endif

                            <img src="{{ asset('uploads/music/' . $song->thumbnail) }}" class="card-img-top"
                                alt="{{ $song->title }}" style="height: 200px; object-fit: cover;">
                            <div class="card-body p-3">
                                <h6 class="card-title mb-1 text-truncate fw-bold">{{ $song->title }}</h6>
                                <small class="text-danger d-block mb-2">{{ $song->artist->name ?? 'Artist Name' }}</small>
                                <div class="d-flex justify-content-between align-items-center text-white-50 small">
                                    <span>{{ $song->language->name ?? 'N/A' }}</span>
                                    <span>{{ $song->year }}</span>
                                </div>
                                <a href="{{ route('user.play', $song->id) }}"
                                    class="btn btn-sm btn-danger w-100 mt-3 fw-bold rounded-pill">PLAY NOW</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Latest Albums -->
        <section class="mb-5 container">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-dark pb-2">
                <h3 class="border-start border-danger border-4 ps-3 text-uppercase m-0">Latest Albums</h3>
                <a href="{{ route('user.albums.index') }}" class="text-danger text-decoration-none fw-bold small">VIEW ALL <i
                        class="bi bi-arrow-right"></i></a>
            </div>

            <div class="row row-cols-1 row-cols-md-5 g-4">
                @foreach($latestAlbums as $album)
                    <div class="col">
                        <div class="card h-100 music-card text-white overflow-hidden position-relative rounded-3 shadow-sm border border-secondary">
                            <img src="{{ asset('uploads/albums/' . $album->cover) }}" class="card-img-top"
                                alt="{{ $album->name }}" style="height: 220px; object-fit: cover;">
                            <div class="card-body p-3 text-center">
                                <h6 class="card-title mb-1 text-truncate fw-bold">{{ $album->name }}</h6>
                                <p class="text-danger small mb-2 text-uppercase">{{ $album->artist->name ?? 'Artist' }}</p>
                                <a href="{{ route('user.albums.show', $album->id) }}"
                                    class="btn btn-sm btn-outline-danger w-100 mt-2 fw-bold rounded-pill">VIEW ALBUM</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Latest Videos -->
        <section class="mb-5 container">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-dark pb-2">
                <h3 class="border-start border-white border-4 ps-3 text-uppercase m-0">Latest Videos</h3>
                <a href="{{ route('user.videos.index') }}" class="text-white text-decoration-none fw-bold small">VIEW ALL <i
                        class="bi bi-arrow-right"></i></a>
            </div>

            <div class="row row-cols-1 row-cols-md-5 g-4">
                @foreach($latestVideos as $video)
                    <div class="col">
                        <div class="card h-100 music-card text-white overflow-hidden position-relative rounded-3">
                            <img src="{{ asset('uploads/videos/' . $video->thumbnail) }}" class="card-img-top"
                                alt="{{ $video->title }}" style="height: 180px; object-fit: cover;">
                            <div class="card-body p-3">
                                <h6 class="card-title mb-1 text-truncate fw-bold">{{ $video->title }}</h6>
                                <small class="text-white-50 d-block mb-2">{{ $video->artist->name ?? 'Artist' }}</small>
                                <a href="{{ route('user.video.show', $video->id) }}"
                                    class="btn btn-sm btn-outline-light w-100 mt-2 fw-bold rounded-pill">WATCH</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Trending Section -->
        <section class="mb-5 container bg-dark p-4 rounded border border-danger shadow-lg">
            <h3 class="mb-4 text-uppercase text-danger fw-bold"><i class="bi bi-fire me-2"></i>Trending Now</h3>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead class="bg-black text-white-50 text-uppercase small">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Title</th>
                            <th scope="col">Artist</th>
                            <th scope="col">Album</th>
                            <th scope="col">Stats</th>
                            <th scope="col" class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @foreach($trendingSongs as $key => $trend)
                            <tr>
                                <td class="text-white-50 fw-bold">{{ $key + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('uploads/music/' . $trend->thumbnail) }}"
                                            class="rounded me-3 border border-secondary" width="40" height="40" alt="Thumb">
                                        <span class="fw-bold">{{ $trend->title }}</span>
                                    </div>
                                </td>
                                <td class="text-danger">{{ $trend->artist->name ?? 'Unknown' }}</td>
                                <td class="text-white-50">{{ $trend->album->name ?? 'Single' }}</td>
                                <td><span class="badge bg-secondary">{{ $trend->year }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('user.play', $trend->id) }}"
                                        class="btn btn-danger btn-sm rounded-pill px-3 fw-bold">Listen</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

    </div>
@endsection