@extends('layouts.admin')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-0 shadow-lg position-relative overflow-hidden"
                    style="background: rgba(20, 20, 20, 0.95); backdrop-filter: blur(10px); color: white; border-radius: 20px;">

                    <!-- Decorative Glow -->
                    <div class="position-absolute top-0 start-50 translate-middle"
                        style="width: 200px; height: 200px; background: radial-gradient(circle, rgba(220, 53, 69, 0.3) 0%, rgba(0,0,0,0) 70%); filter: blur(30px); z-index: 0;">
                    </div>

                    <div class="card-header border-0 bg-transparent text-center pt-4 pb-2 position-relative"
                        style="z-index: 1;">
                        <h2 class="fw-bold text-uppercase letter-spacing-2"
                            style="text-shadow: 0 0 10px rgba(220, 53, 69, 0.8);">
                            <i class="bi bi-pencil-square text-danger me-2"></i> Edit <span
                                class="text-danger">Language</span>
                        </h2>
                    </div>

                    <div class="card-body p-4 p-md-5 position-relative" style="z-index: 1;">
                        <form action="{{ route('admin.languages.update', $language->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-4">
                                <label class="form-label text-white-50 small text-uppercase fw-bold ls-1">Language
                                    Name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-black border-secondary text-danger"><i
                                            class="bi bi-type"></i></span>
                                    <input type="text" name="name"
                                        class="form-control bg-black text-white border-secondary py-3"
                                        value="{{ $language->name }}" required
                                        style="box-shadow: none; transition: border-color 0.3s;">
                                </div>
                                @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="mt-5 text-center d-flex justify-content-center gap-3">
                                <a href="{{ route('admin.languages.index') }}"
                                    class="btn btn-outline-light px-4 py-2 rounded-pill fw-bold">
                                    CANCEL
                                </a>
                                <button type="submit" class="btn btn-danger px-4 py-2 rounded-pill fw-bold shadow-lg">
                                    UPDATE LANGUAGE <i class="bi bi-check-circle ms-2"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection