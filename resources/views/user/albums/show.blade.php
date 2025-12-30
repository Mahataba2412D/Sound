@extends('layouts.app')

@section('title', $album->name)

@section('content')
    <div class="container-fluid bg-black text-white min-vh-100 py-5">
        <div class="container">
            <!-- Album Hero -->
            <div class="row mb-5 align-items-center">
                <div class="col-md-4">
                    <img src="{{ asset('uploads/albums/' . $album->cover) }}" class="img-fluid rounded-4 shadow-lg border border-secondary" 
                         alt="{{ $album->name }}" style="width: 100%; height: 400px; object-fit: cover;">
                </div>
                <div class="col-md-8 ps-md-5 mt-4 mt-md-0">
                    <h5 class="text-danger text-uppercase fw-bold ls-1 mb-2">Album</h5>
                    <h1 class="display-3 fw-bold mb-3">{{ $album->name }}</h1>
                    <div class="d-flex align-items-center gap-4 mb-4">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-person-circle fs-4 text-danger me-2"></i>
                            <span class="fs-5 fw-bold">{{ $album->artist->name ?? 'Unknown Artist' }}</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-calendar-event fs-4 text-white-50 me-2"></i>
                            <span class="fs-5">{{ $album->year }}</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-music-note-list fs-4 text-white-50 me-2"></i>
                            <span class="fs-5">{{ $album->music->count() }} Songs</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tracks Table -->
            <div class="bg-dark p-4 rounded-4 border border-secondary shadow-lg">
                <h3 class="mb-4 text-uppercase fw-bold"><i class="bi bi-list-stars text-danger me-2"></i>Album Tracks</h3>
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead class="bg-black text-white-50 text-uppercase small">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Title</th>
                                <th scope="col">Artist</th>
                                <th scope="col">Language</th>
                                <th scope="col">Year</th>
                                <th scope="col" class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @forelse($album->music as $key => $song)
                                <tr>
                                    <td class="text-white-50 fw-bold">{{ $key + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('uploads/music/' . $song->thumbnail) }}"
                                                class="rounded me-3 border border-secondary" width="45" height="45" alt="Thumb" style="object-fit: cover;">
                                            <span class="fw-bold">{{ $song->title }}</span>
                                        </div>
                                    </td>
                                    <td class="text-danger">{{ $song->artist->name ?? 'Unknown' }}</td>
                                    <td class="text-white-50">{{ $song->language->name ?? 'N/A' }}</td>
                                    <td><span class="badge bg-secondary">{{ $song->year }}</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('user.play', $song->id) }}"
                                            class="btn btn-danger btn-sm rounded-pill px-4 fw-bold">LISTEN <i class="bi bi-play-fill ms-1"></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        No tracks available in this album yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
