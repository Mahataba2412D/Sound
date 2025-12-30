@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card bg-dark border border-secondary shadow-lg">
                    <div class="card-header bg-black border-bottom border-danger text-white">
                        <h4 class="mb-0 text-uppercase fw-bold">My Profile</h4>
                    </div>

                    <div class="card-body text-white">
                        <div class="text-center mb-5">
                            <div class="d-inline-block p-1 border border-danger rounded-circle mb-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=ff0000&color=fff&size=128"
                                    class="rounded-circle" alt="Profile">
                            </div>
                            <h2 class="fw-bold">{{ Auth::user()->name }}</h2>
                            <p class="text-white-50">{{ Auth::user()->email }}</p>
                            <span class="badge {{ Auth::user()->role == 1 ? 'bg-danger' : 'bg-secondary' }}">
                                {{ Auth::user()->role == 1 ? 'Administrator' : 'User' }}
                            </span>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="p-3 border border-secondary rounded bg-black h-100">
                                    <h6 class="text-danger text-uppercase mb-3">Account Details</h6>
                                    <p class="mb-1"><strong class="text-white-50">Member Since:</strong></p>
                                    <p>{{ Auth::user()->created_at->format('F d, Y') }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border border-secondary rounded bg-black h-100">
                                    <h6 class="text-danger text-uppercase mb-3">Activity</h6>
                                    <p class="mb-1 text-white-50">Total Reviews Posted:</p>
                                    <p class="fs-4 fw-bold">{{ $reviewCount }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 text-center">
                            <a href="{{ route('user.profile.edit') }}" class="btn btn-outline-light px-4 me-2">Edit
                                Profile</a>
                            <button class="btn btn-danger px-4" data-bs-toggle="modal"
                                data-bs-target="#passwordModal">Change Password</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Password Change Modal -->
    <div class="modal fade" id="passwordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark border-secondary">
                <div class="modal-header border-bottom border-danger">
                    <h5 class="modal-title text-white fw-bold">CHANGE PASSWORD</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form action="{{ route('user.profile.password') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label text-white-50">Current Password</label>
                            <input type="password" name="current_password"
                                class="form-control bg-black text-white border-secondary" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-white-50">New Password</label>
                            <input type="password" name="new_password"
                                class="form-control bg-black text-white border-secondary" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-white-50">Confirm New Password</label>
                            <input type="password" name="new_password_confirmation"
                                class="form-control bg-black text-white border-secondary" required>
                        </div>
                    </div>
                    <div class="modal-footer border-top border-secondary">
                        <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-danger">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if(session('success'))
        <script>
            alert("{{ session('success') }}");
        </script>
    @endif

    @if($errors->any())
        <script>
            alert("{{ $errors->first() }}");
        </script>
    @endif
@endsection