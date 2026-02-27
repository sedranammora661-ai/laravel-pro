@extends('layouts.app')
@section('title','Edit Comment')

@section('content')
    <div class="container py-4">
        <div class="glass p-4 p-md-5 mx-auto" style="max-width: 620px;">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                <div>
                    <h3 class="m-0 fw-bold">Edit Comment</h3>
                    <div class="text-muted small mt-1">Update your comment</div>
                </div>
                <a href="{{ route('posts.show', $postId) }}" class="btn btn-ghost">Back</a>
            </div>

            <form method="POST" action="{{ route('comments.update', $comment->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label text-muted">Comment</label>
                    <textarea name="comment" rows="4" class="form-control">{{ old('comment', $comment->comment) }}</textarea>
                    @error('comment')
                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('posts.show', $postId) }}" class="btn btn-ghost w-50">Cancel</a>
                    <button class="btn btn-accent w-50">Save</button>
                </div>
            </form>
        </div>
    </div>
@endsection
