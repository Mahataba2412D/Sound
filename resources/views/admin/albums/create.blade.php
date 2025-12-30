@extends('layouts.admin')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-lg position-relative overflow-hidden"
                    style="background: rgba(20, 20, 20, 0.95); backdrop-filter: blur(10px); color: white; border-radius: 20px;">

                    <div class="card-header border-0 bg-transparent text-center pt-4 pb-2">
                        <h2 class="fw-bold text-uppercase ls-1">
                            <i class="bi bi-journal-plus text-danger me-2"></i> Create <span
                                class="text-danger">Album</span>
                        </h2>
                        <p class="text-white-50">Group tracks into a cohesive collection</p>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('admin.albums.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-4">
                                <!-- Album Name -->
                                <div class="col-12">
                                    <label class="form-label text-white-50 small text-uppercase fw-bold ls-1">Album
                                        Name</label>
                                    <input type="text" name="name"
                                        class="form-control bg-black text-white border-secondary py-3"
                                        placeholder="e.g. Midnight Memories" required>
                                    @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>

                                <!-- Artist -->
                                <div class="col-md-6">
                                    <label class="form-label text-white-50 small text-uppercase fw-bold ls-1">Main
                                        Artist</label>
                                    <input type="text" name="artist_name"
                                        class="form-control bg-black text-white border-secondary py-3"
                                        placeholder="Enter Artist Name" required list="artistsList">
                                    <datalist id="artistsList">
                                        @foreach($artists as $artist)
                                            <option value="{{ $artist->name }}">
                                        @endforeach
                                    </datalist>
                                </div>

                                <!-- Year -->
                                <div class="col-md-6">
                                    <label class="form-label text-white-50 small text-uppercase fw-bold ls-1">Release
                                        Year</label>
                                    <input type="number" name="year"
                                        class="form-control bg-black text-white border-secondary py-3"
                                        value="{{ date('Y') }}" required>
                                </div>

                                <!-- Cover Image -->
                                <div class="col-12">
                                    <label class="form-label text-white-50 small text-uppercase fw-bold ls-1">Album
                                        Cover</label>
                                    <div class="p-4 rounded-3 text-center border border-dashed border-secondary"
                                        style="background: rgba(255, 255, 255, 0.02);">
                                        <input type="file" name="cover" id="albumCover" class="d-none" accept="image/*">
                                        <label for="albumCover" class="btn btn-outline-danger px-4 rounded-pill">
                                            <i class="bi bi-image me-2"></i> Choose Cover Art
                                        </label>
                                        <p class="text-white-50 small mt-2 mb-0">Recommended: Square 500x500 (Max 2MB)</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5 text-center d-flex justify-content-center gap-3">
                                <a href="{{ route('admin.albums.index') }}"
                                    class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill fw-bold">CANCEL</a>
                                <button type="submit"
                                    class="btn btn-danger btn-lg px-5 py-3 rounded-pill fw-bold shadow-lg">CREATE
                                    ALBUM</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection