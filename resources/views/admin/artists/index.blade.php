@extends('layouts.admin')

@section('content')
    <div class="container py-4">
        <div class="row mb-4 align-items-center">
            <div class="col-md-8">
                <h2 class="fw-bold text-white mb-0">Artist Management</h2>
                <p class="text-white-50 small mb-0">Manage the voices behind the music</p>
            </div>
            <div class="col-md-4 text-end">
                <a href="{{ route('admin.artists.create') }}" class="btn btn-danger btn-lg rounded-pill fw-bold">
                    <i class="bi bi-person-plus me-2"></i>Add New Artist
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
                                <th class="py-3 border-secondary text-uppercase small ls-1">Artist</th>
                                <th class="py-3 border-secondary text-uppercase small ls-1">Bio</th>
                                <th class="py-3 border-secondary text-uppercase small ls-1">Joined</th>
                                <th class="text-end pe-4 py-3 border-secondary text-uppercase small ls-1">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @forelse($artists as $artist)
                                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                    <td class="ps-4 py-3 fw-bold text-white-50">
                                        {{ ($artists->currentPage() - 1) * $artists->perPage() + $loop->iteration }}
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="position-relative me-3">
                                                <img src="{{ asset('uploads/artists/' . ($artist->image ?? 'default_artist.jpg')) }}"
                                                    alt="Artist" class="rounded-circle border border-danger" width="50"
                                                    height="50" style="object-fit: cover; border-width: 2px !important;">
                                            </div>
                                            <div>
                                                <div class="fw-bold text-white">{{ $artist->name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-white-50">
                                        <span
                                            class="small">{{ Str::limit($artist->bio ?? 'No biography provided.', 60) }}</span>
                                    </td>
                                    <td class="py-3 text-white-50">
                                        <span class="small">{{ $artist->created_at->format('M d, Y') }}</span>
                                    </td>
                                    <td class="text-end pe-4 py-3">
                                        <div class="btn-group gap-2">
                                            <a href="{{ route('admin.artists.edit', $artist->id) }}"
                                                class="btn btn-sm btn-outline-info rounded-pill px-3">
                                                <i class="bi bi-pencil me-1"></i> Edit
                                            </a>
                                            <form action="{{ route('admin.artists.destroy', $artist->id) }}" method="POST"
                                                class="d-inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                                    onclick="return confirm('Deleting this artist might affect related music/videos. Are you sure?')">
                                                    <i class="bi bi-trash me-1"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="bi bi-person-x display-1 mb-3 opacity-25"></i>
                                        <p class="fs-5">No artists found in the spotlight.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($artists->hasPages())
                <div class="card-footer bg-transparent border-top border-secondary py-3">
                    <div class="d-flex justify-content-center">
                        {{ $artists->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <style>
        .ls-1 {
            letter-spacing: 1px;
        }

        .x-small {
            font-size: 0.75rem;
        }

        .table-dark {
            --bs-table-bg: transparent;
        }

        .btn-outline-info:hover {
            color: #000;
        }

        .pagination {
            margin: 0;
        }

        .page-link {
            background: #111;
            border-color: #333;
            color: #fff;
        }

        .page-item.active .page-link {
            background: #dc3545;
            border-color: #dc3545;
        }
    </style>
@endsection