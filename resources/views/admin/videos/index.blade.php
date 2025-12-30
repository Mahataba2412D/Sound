@extends('layouts.admin')

@section('content')
    <div class="container py-4">
        <div class="row mb-4">
            <div class="col-md-8">
                <h2 class="fw-bold text-white">Video Management</h2>
            </div>
            <div class="col-md-4 text-end">
                <a href="{{ route('admin.videos.create') }}" class="btn btn-danger fw-bold">
                    <i class="fas fa-plus me-2"></i>Add New Video
                </a>
            </div>
        </div>

        <div class="card bg-dark border-secondary shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0 align-middle">
                        <thead class="table-secondary">
                            <tr>
                                <th class="ps-4">#</th>
                                <th>Thumbnail</th>
                                <th>Title</th>
                                <th>Artist</th>
                                <th>Language</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($videos as $video)
                                <tr>
                                    <td class="ps-4 fw-bold text-white-50">
                                        {{ ($videos->currentPage() - 1) * $videos->perPage() + $loop->iteration }}
                                    </td>
                                    <td>
                                        <img src="{{ asset('uploads/videos/' . $video->thumbnail) }}" alt="Thumbnail"
                                            class="rounded" width="60" height="40" style="object-fit: cover;">
                                    </td>
                                    <td class="fw-bold">{{ $video->title }}</td>
                                    <td class="text-white-50">{{ $video->artist->name ?? 'N/A' }}</td>
                                    <td class="text-white-50">{{ $video->language->name ?? 'N/A' }}</td>
                                    <td class="text-end pe-4">
                                        <a href="{{ route('admin.videos.edit', $video->id) }}"
                                            class="btn btn-sm btn-outline-info me-2">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.videos.destroy', $video->id) }}" method="POST"
                                            class="d-inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Are you sure you want to delete this video?')">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="fas fa-video fa-3x mb-3"></i>
                                        <p>No videos found.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($videos->hasPages())
                <div class="card-footer bg-dark border-secondary">
                    {{ $videos->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection