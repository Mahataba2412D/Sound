<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SOUND Admin</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;500;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Oswald', sans-serif;
            background-color: #000;
        }

        .sidebar {
            background-color: #111;
            min-height: 100vh;
            border-right: 1px solid #333;
        }

        .nav-link {
            color: #ccc;
            padding: 15px 20px;
            font-size: 1.1rem;
            border-left: 3px solid transparent;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: #000;
            color: #ff0000;
            border-left-color: #ff0000;
        }

        .content-area {
            background-color: #0d0d0d;
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar d-flex flex-column p-0" style="width: 250px; flex-shrink: 0;">
            <div class="p-4 border-bottom border-secondary">
                <h3 class="fw-bold text-white m-0">SOUND<span class="text-danger">.</span> API</h3>
            </div>
            <ul class="nav flex-column mt-4">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                        class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.music.index') }}"
                        class="nav-link {{ request()->routeIs('admin.music.*') ? 'active' : '' }}">
                        <i class="bi bi-music-note-list me-2"></i> Music List
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.albums.index') }}"
                        class="nav-link {{ request()->routeIs('admin.albums.*') ? 'active' : '' }}">
                        <i class="bi bi-journal-album me-2"></i> Albums
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.videos.index') }}"
                        class="nav-link {{ request()->routeIs('admin.videos.*') ? 'active' : '' }}">
                        <i class="bi bi-film me-2"></i> Video List
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.categories.index') }}"
                        class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="bi bi-grid-fill me-2"></i> Categories
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.artists.index') }}"
                        class="nav-link {{ request()->routeIs('admin.artists.*') ? 'active' : '' }}">
                        <i class="bi bi-people-fill me-2"></i> Artists
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.languages.index') }}"
                        class="nav-link {{ request()->routeIs('admin.languages.*') ? 'active' : '' }}">
                        <i class="bi bi-translate me-2"></i> Languages
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.genres.index') }}"
                        class="nav-link {{ request()->routeIs('admin.genres.*') ? 'active' : '' }}">
                        <i class="bi bi-tags-fill me-2"></i> Genres
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}"
               class="nav-link {{ request()->routeIs('admin.users.index') ? 'active' : '' }}">
                </li>
                <li class="nav-item mt-auto">
                    <a href="{{ route('user.home') }}" class="nav-link border-top border-secondary">
                        <i class="bi bi-box-arrow-left me-2"></i> Back to Site
                    </a>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="flex-grow-1 content-area">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>