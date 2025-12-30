@extends('layouts.admin')

@section('content')
    <div class="container py-4">
        <div class="row mb-4">
            <div class="col-md-8">
                <h2 class="fw-bold text-white">Music Management</h2>
            </div>
            <div class="col-md-4 text-end">
                <a href="{{ route('admin.music.create') }}" class="btn btn-danger fw-bold">
                    <i class="bi bi-plus-lg me-2"></i>Add New Track
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card bg-dark border-secondary shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0 align-middle">
                        <thead class="table-secondary">
                            <tr>
                                <th class="ps-4">#</th>
                                <th>Cover</th>
                                <th>Title</th>
                                <th>Artist</th>
                                <th>Category</th>
                                <th>Language</th>
                                <th>Year</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($music as $track)
                                <tr>
                                    <td class="ps-4 fw-bold text-white-50">
                                        {{ ($music->currentPage() - 1) * $music->perPage() + $loop->iteration }}
                                    </td>
                                    <td>
                                        <img src="{{ asset('uploads/music/' . $track->thumbnail) }}" alt="Thumbnail"
                                            class="rounded" width="40" height="40" style="object-fit: cover;">
                                    </td>
                                    <td class="fw-bold">{{ $track->title }}</td>
                                    <td class="text-white-50">{{ $track->artist->name ?? 'N/A' }}</td>
                                    <td class="text-white-50">
                                        <span class="badge bg-danger">{{ $track->category->name ?? 'None' }}</span>
                                    </td>
                                    <td class="text-white-50">{{ $track->language->name ?? 'N/A' }}</td>
                                    <td class="text-white-50">{{ $track->year }}</td>
                                    <td class="text-end pe-4">
                                        <a href="{{ route('admin.music.edit', $track->id) }}"
                                            class="btn btn-sm btn-outline-info me-2">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.music.destroy', $track->id) }}" method="POST"
                                            class="d-inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Are you sure you want to delete this track?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-music-note fa-3x mb-3"></i>
                                        <p>No music tracks found.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($music->hasPages())
                <div class="card-footer bg-dark border-secondary">
                    {{ $music->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection