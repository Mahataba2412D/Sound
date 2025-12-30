@extends('layouts.admin')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card border-0 shadow-lg position-relative overflow-hidden"
                    style="background: rgba(20, 20, 20, 0.95); backdrop-filter: blur(10px); color: white; border-radius: 20px;">

                    <!-- Decorative Glow -->
                    <div class="position-absolute top-0 start-50 translate-middle"
                        style="width: 300px; height: 300px; background: radial-gradient(circle, rgba(220, 53, 69, 0.4) 0%, rgba(0,0,0,0) 70%); filter: blur(40px); z-index: 0;">
                    </div>

                    <div class="card-header border-0 bg-transparent text-center pt-4 pb-2 position-relative"
                        style="z-index: 1;">
                        <h2 class="fw-bold text-uppercase letter-spacing-2"
                            style="text-shadow: 0 0 10px rgba(220, 53, 69, 0.8);">
                            <i class="bi bi-music-note-beamed text-danger me-2"></i> Add New <span
                                class="text-danger">Music</span>
                        </h2>
                        <p class="text-white-50">Share the rhythm with the world</p>
                    </div>

                    <div class="card-body p-5 position-relative" style="z-index: 1;">
                        <form action="{{ route('admin.music.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-4">
                                <!-- Title -->
                                <div class="col-md-6">
                                    <label class="form-label text-white-50 small text-uppercase fw-bold ls-1">Song
                                        Title</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-black border-secondary text-danger"><i
                                                class="bi bi-vinyl"></i></span>
                                        <input type="text" name="title"
                                            class="form-control bg-black text-white border-secondary py-3"
                                            placeholder="e.g. Rockstar" required
                                            style="box-shadow: none; transition: border-color 0.3s;">
                                    </div>
                                </div>

                                <!-- Artist -->
                                <div class="col-md-6">
                                    <label class="form-label text-white-50 small text-uppercase fw-bold ls-1">Artist</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-black border-secondary text-danger"><i
                                                class="bi bi-person-fill"></i></span>
                                        <input type="text" name="artist_name"
                                            class="form-control bg-black text-white border-secondary py-3"
                                            placeholder="Enter Artist Name" required list="artistsList">
                                        <datalist id="artistsList">
                                            @foreach($artists as $artist)
                                                <option value="{{ $artist->name }}">
                                            @endforeach
                                        </datalist>
                                    </div>
                                </div>

                                <!-- Embed Code -->
                                <div class="col-12">
                                    <label class="form-label text-white-50 small text-uppercase fw-bold ls-1">Embed Code
                                        (YouTube/Spotify)</label>
                                    <div class="form-floating text-black">
                                        <textarea name="embed_code" class="form-control bg-dark text-white border-secondary"
                                            placeholder="Paste code here" id="embedFloat" style="height: 100px"
                                            required></textarea>
                                        <label for="embedFloat" class="text-white-50">Paste iframe code here...</label>
                                    </div>
                                </div>

                                <!-- Language -->
                                <div class="col-md-3">
                                    <label
                                        class="form-label text-white-50 small text-uppercase fw-bold ls-1">Language</label>
                                    <input type="text" name="language_name"
                                        class="form-control bg-black text-white border-secondary py-3"
                                        placeholder="e.g. Urdu, Pashto" required list="languagesList">
                                    <datalist id="languagesList">
                                        @foreach($languages as $lang)
                                            <option value="{{ $lang->name }}">
                                        @endforeach
                                    </datalist>
                                </div>

                                <!-- Genre -->
                                <div class="col-md-3">
                                    <label class="form-label text-white-50 small text-uppercase fw-bold ls-1">Genre</label>
                                    <input type="text" name="genre_name"
                                        class="form-control bg-black text-white border-secondary py-3"
                                        placeholder="e.g. Pop, Jazz" list="genresList">
                                    <datalist id="genresList">
                                        @foreach($genres as $genre)
                                            <option value="{{ $genre->name }}">
                                        @endforeach
                                    </datalist>
                                </div>

                                <!-- Album (Optional) -->
                                <div class="col-md-3">
                                    <label class="form-label text-white-50 small text-uppercase fw-bold ls-1">Album</label>
                                    <select name="album_id" class="form-select bg-black text-white border-secondary py-3">
                                        <option value="">Single Track</option>
                                        @foreach($albums as $album)
                                            <option value="{{ $album->id }}" {{ request('album_id') == $album->id ? 'selected' : '' }}>{{ $album->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Category -->
                                <div class="col-md-3">
                                    <label class="form-label text-white-50 small text-uppercase fw-bold ls-1">Category</label>
                                    <select name="category_id" class="form-select bg-black text-white border-secondary py-3">
                                        <option value="">Select Category</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Year -->
                                <div class="col-md-3">
                                    <label class="form-label text-white-50 small text-uppercase fw-bold ls-1">Year</label>
                                    <input type="number" name="year"
                                        class="form-control bg-black text-white border-secondary py-3" value="2025">
                                </div>

                                <!-- Thumbnail -->
                                <div class="col-md-3">
                                    <label class="form-label text-white-50 small text-uppercase fw-bold ls-1">Cover
                                        Art</label>
                                    <input type="file" name="thumbnail"
                                        class="form-control bg-black text-white border-secondary" style="padding: 10px;">
                                </div>

                                <!-- Toggles -->
                                <div class="col-12 mt-4">
                                    <div class="p-3 rounded-3" style="background: rgba(255, 255, 255, 0.05);">
                                        <div class="d-flex gap-4 justify-content-center">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="is_trending" value="1"
                                                    id="trendingSwitch" style="background-color: #333; border-color: #666;">
                                                <label class="form-check-label text-white fw-bold" for="trendingSwitch">🔥
                                                    Trending</label>
                                            </div>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="is_latest" value="1"
                                                    id="latestSwitch" checked
                                                    style="background-color: #333; border-color: #666;">
                                                <label class="form-check-label text-white fw-bold" for="latestSwitch">✨
                                                    Latest Release</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5 text-center">
                                <button type="submit"
                                    class="btn btn-danger btn-lg px-5 py-3 rounded-pill fw-bold shadow-lg position-relative overflow-hidden group-hover-btn">
                                    <span class="position-relative z-1">UPLOAD TRACK <i
                                            class="bi bi-cloud-upload ms-2"></i></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .letter-spacing-2 {
            letter-spacing: 2px;
        }

        .ls-1 {
            letter-spacing: 1px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #dc3545;
            box-shadow: 0 0 10px rgba(220, 53, 69, 0.3);
        }

        .form-check-input:checked {
            background-color: #dc3545 !important;
            border-color: #dc3545 !important;
        }
    </style>
@endsection