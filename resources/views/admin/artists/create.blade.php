@extends('layouts.admin')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-lg position-relative overflow-hidden"
                    style="background: rgba(20, 20, 20, 0.95); backdrop-filter: blur(10px); color: white; border-radius: 20px;">

                    <!-- Decorative Glow -->
                    <div class="position-absolute top-0 start-50 translate-middle"
                        style="width: 300px; height: 300px; background: radial-gradient(circle, rgba(220, 53, 69, 0.4) 0%, rgba(0,0,0,0) 70%); filter: blur(40px); z-index: 0;">
                    </div>

                    <div class="card-header border-0 bg-transparent text-center pt-4 pb-2 position-relative"
                        style="z-index: 1;">
                        <h2 class="fw-bold text-uppercase letter-spacing-2"
                            style="text-shadow: 0 0 10px rgba(220, 53, 69, 0.8);">
                            <i class="bi bi-person-plus text-danger me-2"></i> Add New <span
                                class="text-danger">Artist</span>
                        </h2>
                        <p class="text-white-50">Bring a new talent into the spotlight</p>
                    </div>

                    <div class="card-body p-4 p-md-5 position-relative" style="z-index: 1;">
                        <form action="{{ route('admin.artists.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-4">
                                <!-- Name -->
                                <div class="col-12">
                                    <label class="form-label text-white-50 small text-uppercase fw-bold ls-1">Artist
                                        Name</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-black border-secondary text-danger"><i
                                                class="bi bi-person-badge"></i></span>
                                        <input type="text" name="name"
                                            class="form-control bg-black text-white border-secondary py-3"
                                            placeholder="e.g. Atif Aslam" required
                                            style="box-shadow: none; transition: border-color 0.3s;">
                                    </div>
                                    @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>

                                <!-- Bio -->
                                <div class="col-12">
                                    <label
                                        class="form-label text-white-50 small text-uppercase fw-bold ls-1">Biography</label>
                                    <textarea name="bio" rows="4" class="form-control bg-black text-white border-secondary"
                                        placeholder="Write something about the artist's journey..."></textarea>
                                </div>

                                <!-- Image -->
                                <div class="col-12">
                                    <label class="form-label text-white-50 small text-uppercase fw-bold ls-1">Artist
                                        Avatar</label>
                                    <div class="p-4 rounded-3 text-center border border-dashed border-secondary"
                                        style="background: rgba(255, 255, 255, 0.02);">
                                        <input type="file" name="image" id="artistImage" class="d-none" accept="image/*">
                                        <label for="artistImage" class="btn btn-outline-danger px-4 rounded-pill">
                                            <i class="bi bi-cloud-upload me-2"></i> Choose Profile Image
                                        </label>
                                        <p class="text-white-50 small mt-2 mb-0">Recommended: Square image, max 2MB (JPEG,
                                            PNG)</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5 text-center d-flex justify-content-center gap-3">
                                <a href="{{ route('admin.artists.index') }}"
                                    class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill fw-bold">
                                    CANCEL
                                </a>
                                <button type="submit"
                                    class="btn btn-danger btn-lg px-5 py-3 rounded-pill fw-bold shadow-lg position-relative overflow-hidden">
                                    CREATE ARTIST <i class="bi bi-check-circle ms-2"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .letter-spacing-2 {
            letter-spacing: 2px;
        }

        .ls-1 {
            letter-spacing: 1px;
        }

        .form-control:focus {
            border-color: #dc3545;
            box-shadow: 0 0 10px rgba(220, 53, 69, 0.3);
        }

        .border-dashed {
            border-style: dashed !important;
        }
    </style>
@endsection