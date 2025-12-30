@extends('layouts.admin')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-9">
                <div class="card bg-dark border-danger shadow-lg">
                    <div class="card-header bg-black border-bottom border-danger py-3">
                        <h4 class="m-0 text-white fw-bold">Edit Video</h4>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('admin.videos.update', $video->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label text-white-50">Video Title</label>
                                    <input type="text" name="title"
                                        class="form-control bg-black text-white border-secondary"
                                        value="{{ old('title', $video->title) }}" required>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-label text-white-50">Artist</label>
                                    <input type="text" name="artist_name"
                                        class="form-control bg-black text-white border-secondary"
                                        value="{{ old('artist_name', $video->artist->name ?? '') }}" required
                                        list="artistsList">
                                    <datalist id="artistsList">
                                        @foreach($artists as $artist)
                                            <option value="{{ $artist->name }}">
                                        @endforeach
                                    </datalist>
                                </div>

                                <div class="col-md-12 mb-4">
                                    <label class="form-label text-white-50">Embed Code</label>
                                    <textarea name="embed_code" rows="3"
                                        class="form-control bg-black text-white border-secondary"
                                        required>{{ old('embed_code', $video->embed_code) }}</textarea>
                                </div>

                                <div class="col-md-4 mb-4">
                                    <label class="form-label text-white-50">Language</label>
                                    <input type="text" name="language_name"
                                        class="form-control bg-black text-white border-secondary"
                                        value="{{ old('language_name', $video->language->name ?? '') }}" required
                                        list="languagesList">
                                    <datalist id="languagesList">
                                        @foreach($languages as $lang)
                                            <option value="{{ $lang->name }}">
                                        @endforeach
                                    </datalist>
                                </div>

                                <div class="col-md-4 mb-4">
                                    <label class="form-label text-white-50">Genre</label>
                                    <input type="text" name="genre_name"
                                        class="form-control bg-black text-white border-secondary"
                                        value="{{ old('genre_name', $video->genre->name ?? '') }}" list="genresList">
                                    <datalist id="genresList">
                                        @foreach($genres as $genre)
                                            <option value="{{ $genre->name }}">
                                        @endforeach
                                    </datalist>
                                </div>

                                <div class="col-md-4 mb-4">
                                    <label class="form-label text-white-50">Year</label>
                                    <input type="number" name="year"
                                        class="form-control bg-black text-white border-secondary"
                                        value="{{ old('year', $video->year) }}">
                                </div>

                                <div class="col-md-12 mb-4">
                                    <label class="form-label text-white-50">Change Thumbnail (Optional)</label>
                                    <input type="file" name="thumbnail"
                                        class="form-control bg-black text-white border-secondary">
                                    @if($video->thumbnail)
                                        <div class="mt-2">
                                            <small class="text-white-50">Current:</small><br>
                                            <img src="{{ asset('uploads/videos/' . $video->thumbnail) }}" width="100"
                                                class="rounded mt-1">
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="d-grid mt-3">
                                <button type="submit" class="btn btn-danger btn-lg fw-bold">
                                    Update Video
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection