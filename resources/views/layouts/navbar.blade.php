<nav class="navbar navbar-expand-lg navbar-dark sticky-top glass-navbar">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3 ls-1" href="{{ url('/') }}">
            <span class="text-white">SOU</span><span class="text-danger">ND</span><span class="text-white">.</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="bi bi-grid-fill fs-3 text-white"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 align-items-lg-center">
                <li class="nav-item px-lg-2">
                    <a class="nav-link py-3 {{ request()->routeIs('user.home') ? 'active text-danger' : '' }}"
                        href="{{ route('user.home') }}">
                        <i class="bi bi-house-door-fill me-1"></i> Home
                    </a>
                </li>
                <li class="nav-item px-lg-2">
                    <a class="nav-link py-3 {{ request()->routeIs('user.music.*') ? 'active text-danger' : '' }}"
                        href="{{ route('user.music.index') }}">
                        <i class="bi bi-music-note-beamed me-1"></i> Music
                    </a>
                </li>
                <li class="nav-item px-lg-2">
                    <a class="nav-link py-3 {{ request()->routeIs('user.videos.*') ? 'active text-danger' : '' }}"
                        href="{{ route('user.videos.index') }}">
                        <i class="bi bi-play-btn-fill me-1"></i> Videos
                    </a>
                </li>
                <li class="nav-item px-lg-2">
                    <a class="nav-link py-3 {{ request()->routeIs('user.albums.*') ? 'active text-danger' : '' }}"
                        href="{{ route('user.albums.index') }}">
                        <i class="bi bi-journal-album me-1"></i> Albums
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3 py-2 py-lg-0">
                <form action="{{ route('search') }}" method="GET" class="search-form position-relative">
                    <input class="form-control rounded-pill bg-dark border-secondary text-white ps-4 pe-5" type="search"
                        name="q" placeholder="Discover sound..." aria-label="Search"
                        style="background: rgba(255,255,255,0.05) !important;">
                    <button
                        class="btn btn-link text-white-50 position-absolute end-0 top-50 translate-middle-y pe-3 border-0"
                        type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </form>

                <ul class="navbar-nav ms-auto align-items-lg-center">
                    @guest
                        <li class="nav-item">
                            <a class="btn btn-outline-light rounded-pill px-4 me-2 border-0"
                                href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-danger rounded-pill px-4 shadow-sm" href="{{ route('register') }}">Join
                                Now</a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 py-2 px-3 rounded-pill"
                                href="#" role="button" data-bs-toggle="dropdown"
                                style="background: rgba(255,255,255,0.05);">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=dc3545&color=fff&size=32"
                                    class="rounded-circle border border-danger border-2" width="32" height="32" alt="p">
                                <span class="d-none d-lg-inline">{{ Auth::user()->name }}</span>
                            </a>
                            <ul
                                class="dropdown-menu dropdown-menu-dark dropdown-menu-end border-secondary shadow-lg mt-2 slideIn rounded-4">
                                @if(Auth::user()->role == 1)
                                    <li>
                                        <a class="dropdown-item py-2 px-4 d-flex align-items-center gap-2 mt-2"
                                            href="{{ route('admin.dashboard') }}">
                                            <i class="bi bi-speedometer2 text-danger"></i> Admin Dashboard
                                        </a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider border-secondary mx-3">
                                    </li>
                                @endif
                                <li>
                                    <a class="dropdown-item py-2 px-4 d-flex align-items-center gap-2"
                                        href="{{ route('user.profile') }}">
                                        <i class="bi bi-person-circle text-white-50"></i> My Profile
                                    </a>
                                </li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button
                                            class="dropdown-item py-2 px-4 text-danger d-flex align-items-center gap-2 mb-2"
                                            type="submit">
                                            <i class="bi bi-box-arrow-right"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </div>
</nav>

<style>
    .glass-navbar {
        background: rgba(0, 0, 0, 0.85);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        padding: 0.5rem 0;
    }

    .nav-link {
        font-family: 'Oswald', sans-serif;
        font-size: 0.95rem;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        position: relative;
    }

    .nav-link:after {
        content: '';
        position: absolute;
        bottom: 10px;
        left: 50%;
        width: 0;
        height: 2px;
        background: #dc3545;
        transition: all 0.3s ease;
        transform: translateX(-50%);
    }

    .nav-link:hover:after,
    .nav-link.active:after {
        width: calc(100% - 20px);
    }

    .slideIn {
        animation-name: slideIn;
        animation-duration: 0.3s;
        animation-fill-mode: both;
    }

    @keyframes slideIn {
        0% {
            transform: translateY(1rem);
            opacity: 0;
        }

        100% {
            transform: translateY(0rem);
            opacity: 1;
        }
    }

    .search-form input::placeholder {
        color: rgba(255, 255, 255, 0.3) !important;
        font-size: 0.9rem;
    }

    .search-form input:focus {
        background: rgba(255, 255, 255, 0.1) !important;
        box-shadow: none;
        border-color: #dc3545 !important;
        width: 250px;
    }

    @media (min-width: 992px) {
        .search-form input {
            width: 200px;
            transition: all 0.3s ease;
        }
    }

    .dropdown-item {
        font-size: 0.9rem;
        transition: all 0.2s ease;
    }

    .dropdown-item:hover {
        background: rgba(220, 53, 69, 0.1);
        color: #fff;
        padding-left: 1.75rem;
    }
</style>