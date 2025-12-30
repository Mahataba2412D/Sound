@extends('layouts.admin')

@section('content')
    <div class="container py-4">
        <div class="row mb-4 align-items-center">
            <div class="col-md-8">
                <h2 class="fw-bold text-white mb-0">Language Settings</h2>
                <p class="text-white-50 small mb-0">Manage linguistic diversity for your media</p>
            </div>
            <div class="col-md-4 text-end">
                <a href="{{ route('admin.languages.create') }}" class="btn btn-danger rounded-pill fw-bold">
                    <i class="bi bi-plus-lg me-2"></i>Add Language
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4"
                style="background: rgba(25, 135, 84, 0.2); color: #75b798;" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-md-12">
                <div class="card bg-dark border-0 shadow-lg rounded-4 overflow-hidden"
                    style="background: rgba(20, 20, 20, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-dark table-hover mb-0 align-middle">
                                <thead style="background: rgba(220, 53, 69, 0.1);">
                                    <tr>
                                        <th class="ps-4 py-3 border-secondary text-uppercase small ls-1">#</th>
                                        <th class="py-3 border-secondary text-uppercase small ls-1">Language Name</th>
                                        <th class="py-3 border-secondary text-uppercase small ls-1">Created At</th>
                                        <th class="text-end pe-4 py-3 border-secondary text-uppercase small ls-1">Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($languages as $lang)
                                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                            <td class="ps-4 py-3 fw-bold text-white-50">
                                                {{ ($languages->currentPage() - 1) * $languages->perPage() + $loop->iteration }}
                                            </td>
                                            <td class="py-3">
                                                <span class="fw-bold text-white fs-5">{{ $lang->name }}</span>
                                            </td>
                                            <td class="py-3 text-white-50">
                                                {{ $lang->created_at->format('M d, Y') }}
                                            </td>
                                            <td class="text-end pe-4 py-3">
                                                <div class="btn-group gap-2">
                                                    <a href="{{ route('admin.languages.edit', $lang->id) }}"
                                                        class="btn btn-sm btn-outline-info rounded-pill px-3">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form action="{{ route('admin.languages.destroy', $lang->id) }}"
                                                        method="POST" class="d-inline-block">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                                            onclick="return confirm('Are you sure you want to delete this language?')">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-5 text-muted">
                                                <i class="bi bi-translate display-1 mb-3 opacity-25"></i>
                                                <p>No languages added yet.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="mt-4 d-flex justify-content-center">
                    {{ $languages->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection