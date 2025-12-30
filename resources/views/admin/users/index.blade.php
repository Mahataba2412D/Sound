@extends('layouts.admin')

@section('content')
    <div class="container py-4">
        <div class="row mb-4 align-items-center">
            <div class="col-md-8">
                <h2 class="fw-bold text-white mb-0">User Management</h2>
                <p class="text-white-50 small mb-0">Manage community access and member profiles</p>
            </div>
            <div class="col-md-4 text-end">
                <div class="badge bg-danger rounded-pill px-4 py-2">
                    <i class="bi bi-people-fill me-2"></i> {{ $users->total() }} Total Members
                </div>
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
                                <th class="py-3 border-secondary text-uppercase small ls-1">Member</th>
                                <th class="py-3 border-secondary text-uppercase small ls-1">Email Address</th>
                                <th class="py-3 border-secondary text-uppercase small ls-1">Status</th>
                                <th class="py-3 border-secondary text-uppercase small ls-1">Joined Date</th>
                                <th class="text-end pe-4 py-3 border-secondary text-uppercase small ls-1">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @forelse($users as $user)
                                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                    <td class="ps-4 py-3 fw-bold text-white-50">
                                        {{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=dc3545&color=fff&size=40"
                                                class="rounded-circle border border-danger border-2 me-3" width="40"
                                                height="40">
                                            <div>
                                                <div class="fw-bold text-white">{{ $user->name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <span class="text-white-50">{{ $user->email }}</span>
                                    </td>
                                    <td class="py-3">
                                        @if($user->role == 1)
                                            <span class="badge bg-danger rounded-pill px-3 py-1">ADMIN</span>
                                        @else
                                            <span class="badge bg-secondary rounded-pill px-3 py-1">MEMBER</span>
                                        @endif
                                    </td>
                                    <td class="py-3 text-white-50 small">
                                        {{ $user->created_at->format('M d, Y') }}
                                        <div class="x-small text-secondary">{{ $user->created_at->diffForHumans() }}</div>
                                    </td>
                                    <td class="text-end pe-4 py-3">
                                        @if($user->role != 1)
                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                                class="d-inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                                    onclick="return confirm('Immediately revoke access and delete user? This cannot be undone.')">
                                                    <i class="bi bi-trash me-1"></i> Delete
                                                </button>
                                            </form>
                                        @else
                                            <span class="badge bg-dark border border-secondary text-secondary rounded-pill px-3">
                                                <i class="bi bi-shield-lock me-1"></i> Protected
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-people display-1 mb-3 opacity-25"></i>
                                        <p class="fs-5">No community members found.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($users->hasPages())
                <div class="card-footer bg-transparent border-top border-secondary py-3">
                    <div class="d-flex justify-content-center">
                        {{ $users->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection