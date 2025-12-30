@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card bg-dark border border-secondary shadow-lg">
                    <div class="card-header bg-black border-bottom border-danger text-white">
                        <h4 class="mb-0 text-uppercase fw-bold">Edit Profile</h4>
                    </div>

                    <div class="card-body text-white">
                        <form action="{{ route('user.profile.update') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label text-white-50 small text-uppercase fw-bold">Full Name</label>
                                <input type="text" name="name" class="form-control bg-black text-white border-secondary"
                                    value="{{ old('name', $user->name) }}" required>
                                @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-white-50 small text-uppercase fw-bold">Email Address</label>
                                <input type="email" name="email" class="form-control bg-black text-white border-secondary"
                                    value="{{ old('email', $user->email) }}" required>
                                @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-white-50 small text-uppercase fw-bold">Phone Number</label>
                                <input type="text" name="phone" class="form-control bg-black text-white border-secondary"
                                    value="{{ old('phone', $user->phone) }}" placeholder="e.g. +92 300 1234567">
                                @error('phone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-white-50 small text-uppercase fw-bold">Address</label>
                                <textarea name="address" rows="3" class="form-control bg-black text-white border-secondary"
                                    placeholder="Your full address...">{{ old('address', $user->address) }}</textarea>
                                @error('address') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="mt-4 text-end">
                                <a href="{{ route('user.profile') }}" class="btn btn-outline-light me-2">Cancel</a>
                                <button type="submit" class="btn btn-danger px-5 fw-bold">SAVE CHANGES</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection