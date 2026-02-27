@extends('layouts.app')
@section('title','Edit Category')

@section('content')
    <div class="container py-4">
        <div>
                    <h1 class="m-0 fw-bold" style="color:#FF8A00;">Edit Category</h1>
                    <div class="text-muted small mt-1">Update title and image</div>
                </div>
<br>
                <a href="{{ route('categories.index') }}" class="btn btn-ghost">
                   <- Back
                </a>


        <div class="row justify-content-center">
            <div class="col-12 col-lg-4">
                <div class="glass p-4 p-md-5">

                    <form method="POST"
                          action="{{ route('categories.update', $category->id) }}"
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label text-muted">Title</label>
                            <input
                                type="text"
                                name="title"
                                class="form-control"
                                value="{{ old('title', $category->title) }}"
                                placeholder="Category title"
                                required
                            >
                            @error('title')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>


                        <div class="mb-3">
                            <label class="form-label text-muted">Current Image</label>
                            <div class="glass p-2" style="border-radius: 14px;">
                                <img
                                    src="{{ asset('images/category/'.$category->image) }}"
                                    alt="{{ $category->title }}"
                                    class="w-100"
                                    style="max-height: 260px; object-fit: cover; border-radius: 12px;"
                                    onerror="this.style.display='none'"
                                >
                            </div>
                            <div class="text-muted small mt-2">
                                Uploading a new file will replace the current image.
                            </div>
                        </div>


                        <div class="mb-4">
                            <label class="form-label text-muted">New Image (optional)</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            @error('image')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>


                        <div class="d-flex gap-2">
                            <a href="{{ route('categories.index') }}" class="btn btn-ghost w-50">
                                Cancel
                            </a>
                            <button class="btn btn-accent w-50">
                                Update
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>
@endsection
`0
