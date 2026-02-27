@extends('layouts.app')
@section('title','Create Post')

@section('content')

    <div class="row justify-content-center mt-4">
        <div class="col-lg-7 col-xl-6">

            <div class="glass p-5">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold m-0">Create New Post</h3>

                    <a href="{{ route('posts.index') }}"
                       class="btn btn-ghost btn-sm">
                        ← Back
                    </a>
                </div>

                <form method="POST" action="{{ route('posts.store') }}">
                    @csrf


                    <div class="mb-4">
                        <label class="form-label text-muted">Title</label>
                        <input type="text"
                               name="title"
                               class="form-control"
                               value="{{ old('title') }}"
                               placeholder="Post title">

                        @error('title')
                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- CONTENT --}}
                    <div class="mb-4">
                        <label class="form-label text-muted">Content</label>
                        <textarea name="content"
                                  rows="6"
                                  class="form-control"
                                  placeholder="Write your post...">{{ old('content') }}</textarea>

                        @error('content')
                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                        @enderror
                    </div>


                    <div class="mb-4">
                        <label class="form-label text-muted">Category</label>

                        <select name="category_id" class="form-select">
                            <option value="">Select Category --</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->title }}
                                </option>
                            @endforeach
                        </select>

                        @error('category_id')
                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                        @enderror
                    </div>


                    <div class="mb-4">
                        <label class="form-label text-muted">Tags</label>

                        <select name="tags[]"
                                class="form-select"
                                multiple
                                size="5">
                            @foreach($tags as $tag)
                                <option value="{{ $tag->id }}"
                                    {{ collect(old('tags'))->contains($tag->id) ? 'selected' : '' }}>
                                    {{ $tag->name }}
                                </option>
                            @endforeach
                        </select>

                        <small class="text-muted d-block mt-2">
                            Hold Ctrl / Cmd to select multiple
                        </small>

                        @error('tags')
                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                        @enderror
                    </div>


                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('posts.index') }}"
                           class="btn btn-ghost">
                            Cancel
                        </a>

                        <button class="btn btn-accent px-4">
                            Create Post
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>

@endsection
