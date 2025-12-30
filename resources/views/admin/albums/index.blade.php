@extends('layouts.admin')

@section('content')
    <div class="container py-4">
        <div class="row mb-4 align-items-center">
            <div class="col-md-8">
                <h2 class="fw-bold text-white mb-0">Album Management</h2>
                <p class="text-white-50 small mb-0">Organize music into beautiful collections</p>
            </div>
            <div class="col-md-4 text-end">
                <a href="{{ route('admin.albums.create') }}" class="btn btn-danger btn-lg rounded-pill fw-bold">
                    <i class="bi bi-journal-plus me-2"></i>Create Album
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm"
                style="background: rgba(25, 135, 84, 0.2); color: #75b798;" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card bg-dark border-0 shadow-lg rounded-4 overflow-hidden"
            style="background: rgba(20, 20, 20, 0.95); backdrop-filter: blur(10px);">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0 align-middle">
                        <thead style="background: rgba(220, 53, 69, 0.1);">
                            <tr>
                                <th class="ps-4 py-3 border-secondary text-uppercase small ls-1">#</th>
                                <th class="py-3 border-secondary text-uppercase small ls-1">Album</th>
                                <th class="py-3 border-secondary text-uppercase small ls-1">Artist</th>
                                <th class="py-3 border-secondary text-uppercase small ls-1">Year</th>
                                <th class="py-3 border-secondary text-uppercase small ls-1">Tracks</th>
                                <th class="text-end pe-4 py-3 border-secondary text-uppercase small ls-1">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @forelse($albums as $album)
                                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                    <td class="ps-4 py-3 fw-bold text-white-50">
                                        {{ ($albums->currentPage() - 1) * $albums->perPage() + $loop->iteration }}
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('uploads/albums/' . ($album->cover ?? 'default_album.jpg')) }}"
                                                class="rounded border border-secondary me-3" width="50" height="50"
                                                style="object-fit: cover;">
                                            <div>
                                                <div class="fw-bold text-white">{{ $album->name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-danger fw-bold">
                                        {{ $album->artist->name ?? 'Unknown' }}
                                    </td>
                                    <td class="py-3 text-white-50">
                                        {{ $album->year ?? 'N/A' }}
                                    </td>
                                    <td class="py-3">
                                        <span class="badge bg-secondary rounded-pill px-3">{{ $album->music->count() }}
                                            Tracks</span>
                                    </td>
                                    <td class="text-end pe-4 py-3">
                                        <div class="btn-group gap-2">
                                            <a href="{{ route('admin.music.create', ['album_id' => $album->id]) }}"
                                                class="btn btn-sm btn-outline-success rounded-pill px-3" title="Add song to this album">
                                                <i class="bi bi-plus-lg"></i> Add Song
                                            </a>
                                            <a href="{{ route('admin.albums.edit', $album->id) }}"
                                                class="btn btn-sm btn-outline-info rounded-pill px-3">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.albums.destroy', $album->id) }}" method="POST"
                                                class="d-inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                                    onclick="return confirm('Delete this album? Tracks will remain but become singles.')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-journal-x display-1 mb-3 opacity-25"></i>
                                        <p class="fs-5">No albums found.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($albums->hasPages())
                <div class="card-footer bg-transparent border-top border-secondary py-3">
                    <div class="d-flex justify-content-center">
                        {{ $albums->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection