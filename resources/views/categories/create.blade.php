@extends('layouts.app')
@section('title','Create Category')

@section('content')
    <div class="container py-4">

        <div class="glass p-4 p-md-5 mx-auto" style="max-width: 720px;">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
                <div>
                    <h3 class="m-0 fw-bold">Create Category</h3>
                    <div class="text-muted small mt-1">Add a new category with title + image</div>
                </div>
                <a href="{{ route('categories.index') }}" class="btn btn-ghost btn-sm">Back</a>
            </div>

            <form method="POST" action="{{ route('categories.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label text-muted">Title</label>
                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        value="{{ old('title') }}"
                        placeholder="Category title"
                    >
                    @error('title')
                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label text-muted">Image</label>
                    <input type="file" name="image" class="form-control">
                    @error('image')
                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                    @enderror
                    <div class="text-muted small mt-2">PNG/JPG recommended</div>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-accent w-50 fw-semibold">Create</button>
                    <a href="{{ route('categories.index') }}" class="btn btn-ghost w-50">Cancel</a>
                </div>
            </form>
        </div>

    </div>
@endsection

