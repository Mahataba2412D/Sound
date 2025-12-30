@extends('layouts.admin')

@section('content')
    <div class="container-fluid p-0" style="background-color: #0d0d0d; min-height: 100vh; color: #fff;">
        <!-- Top Bar -->
        <div
            class="d-flex justify-content-between align-items-center px-4 py-3 bg-black border-bottom border-secondary shadow-sm">
            <h4 class="m-0 fw-bold"><i class="bi bi-soundwave text-danger me-2"></i>SOUND <span
                    class="text-secondary fw-light">Dashboard</span></h4>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white-50 small text-uppercase">Welcome, Admin</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger">LOGOUT</button>
                </form>
            </div>
        </div>

        <div class="container pt-5">
            <!-- Stats Row -->
            <div class="row g-4 mb-5">
                <!-- Total Songs -->
                <div class="col-md-3">
                    <div class="p-4 rounded-3 h-100 position-relative overflow-hidden shadow-lg stats-card"
                        style="background: linear-gradient(145deg, #1a1a1a, #000);">
                        <div class="position-absolute top-0 end-0 p-3 opacity-25">
                            <i class="bi bi-music-note-beamed display-1 text-danger"></i>
                        </div>
                        <h6 class="text-uppercase text-secondary letter-spacing-1 mb-3">Total Songs</h6>
                        <h1 class="display-3 fw-bold text-white mb-0">{{ $stats['totalSongs'] }}</h1>
                        <small class="text-success"><i class="bi bi-arrow-up-short"></i> Live Count</small>
                    </div>
                </div>

                <!-- Total Videos -->
                <div class="col-md-3">
                    <div class="p-4 rounded-3 h-100 position-relative overflow-hidden shadow-lg stats-card"
                        style="background: linear-gradient(145deg, #1a1a1a, #000);">
                        <div class="position-absolute top-0 end-0 p-3 opacity-25">
                            <i class="bi bi-camera-video display-1 text-danger"></i>
                        </div>
                        <h6 class="text-uppercase text-secondary letter-spacing-1 mb-3">Total Videos</h6>
                        <h1 class="display-3 fw-bold text-white mb-0">{{ $stats['totalVideos'] }}</h1>
                        <small class="text-success"><i class="bi bi-arrow-up-short"></i> Live Count</small>
                    </div>
                </div>

                <!-- Total Users -->
                <div class="col-md-3">
                    <div class="p-4 rounded-3 h-100 position-relative overflow-hidden shadow-lg stats-card"
                        style="background: linear-gradient(145deg, #1a1a1a, #000);">
                        <div class="position-absolute top-0 end-0 p-3 opacity-25">
                            <i class="bi bi-people display-1 text-danger"></i>
                        </div>
                        <h6 class="text-uppercase text-secondary letter-spacing-1 mb-3">Active Users</h6>
                        <h1 class="display-3 fw-bold text-white mb-0">{{ $stats['totalUsers'] }}</h1>
                        <small class="text-white-50">Registered Accounts</small>
                    </div>
                </div>

                <!-- Trending Content -->
                <div class="col-md-3">
                    <div class="p-4 rounded-3 h-100 position-relative overflow-hidden shadow-lg stats-card"
                        style="background: linear-gradient(145deg, #2d0a0a, #000);">
                        <div class="position-absolute top-0 end-0 p-3 opacity-25">
                            <i class="bi bi-fire display-1 text-white"></i>
                        </div>
                        <h6 class="text-uppercase text-danger letter-spacing-1 mb-3 fw-bold">Trending Now</h6>
                        <h1 class="display-3 fw-bold text-white mb-0">{{ $stats['trendingContent'] }}</h1>
                        <small class="text-white-50">Hot Items</small>
                    </div>
                </div>
            </div>

            <!-- Quick Actions & Recent Activity -->
            <div class="row g-4">
                <div class="col-md-8">
                    <div class="bg-black border border-secondary rounded-3 p-4 shadow h-100">
                        <h5 class="text-white mb-4 border-start border-danger border-4 ps-3">QUICK ACTIONS</h5>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="{{ route('admin.music.create') }}"
                                class="btn btn-lg btn-danger px-5 py-3 rounded-pill fw-bold shadow-sm action-btn">
                                <i class="bi bi-plus-lg me-2"></i> Upload Music
                            </a>
                            <a href="{{ route('admin.videos.create') }}"
                                class="btn btn-lg btn-outline-light px-5 py-3 rounded-pill fw-bold border-2 action-btn">
                                <i class="bi bi-film me-2"></i> Upload Video
                            </a>
                            <a href="{{ route('admin.artists.create') }}"
                                class="btn btn-lg btn-dark px-5 py-3 rounded-pill fw-bold border-2 text-white action-btn">
                                <i class="bi bi-person-plus me-2"></i> Add Artist
                            </a>
                            <a href="{{ route('admin.categories.index') }}"
                                class="btn btn-lg btn-dark px-5 py-3 rounded-pill fw-bold border-2 text-secondary action-btn">
                                <i class="bi bi-grid-fill me-2"></i> Categories
                            </a>
                            <a href="{{ route('admin.settings.index') }}"
                                class="btn btn-lg btn-dark px-5 py-3 rounded-pill fw-bold border-2 text-secondary action-btn">
                                <i class="bi bi-gear me-2"></i> Settings
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="bg-black border border-secondary rounded-3 p-4 shadow h-100">
                        <h5 class="text-white mb-4 border-start border-danger border-4 ps-3">SERVER STATUS</h5>
                        <ul class="list-unstyled text-white-50">
                            <li class="d-flex justify-content-between mb-3 border-bottom border-dark pb-2">
                                <span>Database Connection</span>
                                <span class="text-success fw-bold">Online</span>
                            </li>
                            <li class="d-flex justify-content-between mb-3 border-bottom border-dark pb-2">
                                <span>Storage Usage</span>
                                <span class="text-warning fw-bold">45%</span>
                            </li>
                            <li class="d-flex justify-content-between">
                                <span>Last Backup</span>
                                <span class="text-light">2 Hours ago</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .letter-spacing-1 {
            letter-spacing: 1px;
        }

        .stats-card {
            transition: transform 0.3s ease;
            border: 1px solid #222;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            border-color: #ff0000;
        }

        .action-btn {
            transition: all 0.2s;
        }

        .action-btn:hover {
            transform: scale(1.05);
        }
    </style>
@endsection