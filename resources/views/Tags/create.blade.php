@extends('layouts.app')
@section('title','Create Tag')

@section('content')
    <div class="container py-4">


        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="m-0 fw-bold"  style="color:#FF8A00;">Create Tag</h3>
                <div class="text-muted small">Tags have name only</div>
            </div>

            <a href="{{ route('tags.index') }}" class="btn btn-ghost">
                Back
            </a>
        </div>


        <div class="glass p-4 p-md-5">
            <form method="POST" action="{{ route('tags.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label text-muted">Name</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="Tag name"
                        value="{{ old('name') }}"
                        required
                    >
                    @error('name')
                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-accent">
                        Create
                    </button>
                    <a href="{{ route('tags.index') }}" class="btn btn-ghost">
                        Cancel
                    </a>
                </div>

            </form>
        </div>

    </div>
@endsection
