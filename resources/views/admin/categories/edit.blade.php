@extends('layouts.admin')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card bg-dark border-secondary shadow-lg">
                    <div class="card-header bg-black border-bottom border-danger py-3">
                        <h4 class="m-0 text-white fw-bold">Edit Category</h4>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <label class="form-label text-white-50">Category Name</label>
                                <input type="text" name="name" class="form-control bg-black text-white border-secondary"
                                    value="{{ old('name', $category->name) }}" required>
                                @error('name')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-white-50">Description (Optional)</label>
                                <textarea name="description" rows="4"
                                    class="form-control bg-black text-white border-secondary">{{ old('description', $category->description) }}</textarea>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('admin.categories.index') }}" class="text-white-50 text-decoration-none">
                                    <i class="fas fa-arrow-left me-2"></i>Back to List
                                </a>
                                <button type="submit" class="btn btn-danger fw-bold px-5">
                                    Update Category
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection