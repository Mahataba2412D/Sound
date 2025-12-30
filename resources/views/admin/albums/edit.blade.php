@extends('layouts.admin')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-lg position-relative overflow-hidden"
                    style="background: rgba(20, 20, 20, 0.95); backdrop-filter: blur(10px); color: white; border-radius: 20px;">

                    <div class="card-header border-0 bg-transparent text-center pt-4 pb-2">
                        <h2 class="fw-bold text-uppercase ls-1">
                            <i class="bi bi-pencil-square text-danger me-2"></i> Edit <span class="text-danger">Album</span>
                        </h2>
                        <p class="text-white-50">Update collection details and artwork</p>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('admin.albums.update', $album->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row g-4">
                                <!-- Album Name -->
                                <div class="col-12">
                                    <label class="form-label text-white-50 small text-uppercase fw-bold ls-1">Album
                                        Name</label>
                                    <input type="text" name="name"
                                        class="form-control bg-black text-white border-secondary py-3"
                                        value="{{ $album->name }}" required>
                                    @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>

                                <!-- Artist -->
                                <div class="col-md-6">
                                    <label class="form-label text-white-50 small text-uppercase fw-bold ls-1">Main
                                        Artist</label>
                                    <input type="text" name="artist_name"
                                        class="form-control bg-black text-white border-secondary py-3"
                                        value="{{ old('artist_name', $album->artist->name ?? '') }}" required
                                        list="artistsList">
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
                                        value="{{ $album->year }}" required>
                                </div>

                                <!-- Current Cover & Upload -->
                                <div class="col-12 text-center mb-4">
                                    <label
                                        class="form-label d-block text-white-50 small text-uppercase fw-bold ls-1 mb-3">Album
                                        Artwork</label>
                                    <div class="d-inline-block position-relative">
                                        <img src="{{ asset('uploads/albums/' . ($album->cover ?? 'default_album.jpg')) }}"
                                            id="coverPreview" class="rounded-3 shadow-lg border border-secondary"
                                            width="200" height="200" style="object-fit: cover;">
                                        <div class="mt-3">
                                            <input type="file" name="cover" id="albumCover" class="d-none" accept="image/*">
                                            <label for="albumCover" class="btn btn-sm btn-outline-danger px-4 rounded-pill">
                                                <i class="bi bi-camera me-1"></i> Update Cover Art
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5 text-center d-flex justify-content-center gap-3">
                                <a href="{{ route('admin.albums.index') }}"
                                    class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill fw-bold">CANCEL</a>
                                <button type="submit"
                                    class="btn btn-danger btn-lg px-5 py-3 rounded-pill fw-bold shadow-lg">SAVE
                                    UPDATES</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection