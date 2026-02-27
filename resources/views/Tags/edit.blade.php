@extends('layouts.app')
@section('title','Edit Tag')

@section('content')
    <div class="container py-4">

        <a href="{{ route('tags.index') }}" class="btn btn-ghost">
            <- Back
        </a>
            <div class="d-flex justify-content-center align-items-start flex-wrap gap-3">
                <div>
                    <h2 class="m-0 fw-bold"  style="color:#FF8A00">Edit Tag</h2><br>
                    <div class="text-muted small mt-1">Update tag name</div>
                </div>

            </div>
<br>


        <div class="row justify-content-center">
            <div class="col-12 col-lg-5">
                <div class="glass p-4 p-md-5">
                    <form method="POST" action="{{ route('tags.update', $tag->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label text-muted">Name</label>
                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="{{ old('name', $tag->name) }}"
                                placeholder="Tag name"
                                required
                            >
                            @error('name')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('tags.index') }}" class="btn btn-ghost w-50">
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
