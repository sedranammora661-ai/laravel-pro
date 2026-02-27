@extends('layouts.app')

@section('title','show post')

@section('content')
    <div class="mt-4">

        <div>
            <a href="{{ route('posts.index') }}" class="btn btn-ghost mb-4">← Back</a>
        </div>

        <div class="glass mx-auto p-5 mb-5 text-center" style="max-width: 520px;">
            <img
                src="{{ asset('images/users/'.$post->user->image) }}"
                class="mb-4"
                width="180" height="190"
                style="border:2px solid rgba(255,138,0,.4); box-shadow:0 0 25px rgba(255,138,0,.3);"
            >

            <h6 class="fw-bold mt-2">{{ $post->user->name }}</h6>

            <h2 class="fw-bold mt-3">{{ $post->title }}</h2>

            <p class="text-muted mt-3">{{ $post->content }}</p>

            <div class="mt-3">
                <span class="badge badge-accent px-2 py-2">{{ $post->category->title }}</span>
            </div>

            <div class="mt-3">
                @forelse($post->tags as $tag)
                    <span class="badge badge-accent me-2 px-3 py-2">{{ $tag->name }}</span>
                @empty
                    <span class="text-muted small">No tags</span>
                @endforelse
            </div>

            <div class="d-flex justify-content-center gap-3 mt-4">
                @can('update', $post)
                    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-ghost btn-sm">Edit</a>
                @endcan

                @can('delete', $post)
                    <form method="POST" action="{{ route('posts.destroy', $post->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-accent btn-sm">Delete</button>
                    </form>
                @endcan
            </div>
        </div>

        @auth
            <div class="glass mx-auto p-4 mb-2" style="max-width:520px;">
                <h6 class="fw-bold mb-2">Add Comment</h6>

                <form method="POST" action="{{ route('comment.store', $post->id) }}">
                    @csrf
                    <textarea name="comment" class="form-control mb-3" rows="3" placeholder="Write your comment..."></textarea>
                    <button type="submit" class="btn btn-accent w-100">Comment</button>
                </form>
            </div>
        @endauth

        <div class="mx-auto" style="max-width:520px;">
            @forelse($post->comments as $comment)
                <div class="glass p-4 mb-4 d-flex gap-3">
                    <img
                        src="{{ asset('images/users/'.$comment->user->image) }}"
                        class="rounded-circle"
                        width="50" height="50"
                        style="border:1px solid rgba(255,138,0,.3);"
                    >

                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold m-1">{{ $comment->user->name }}</h6>

                            <div class="d-flex gap-2">
                                @can('delete', $comment)
                                    <form method="POST" action="{{ route('comments.destroy', $comment->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-sm">Delete</button>
                                    </form>
                                @endcan

                                @can('update', $comment)
                                    <a href="{{ route('comments.edit',$comment->id) }}" type="button" class="btn btn-ghost btn-sm"
                                            onclick="toggleEdit({{ $comment->id }})">
                                        Edit
                                    </a>
                                @endcan
                            </div>
                        </div>

                        <p class="mt-3 text-muted mb-0">{{ $comment->comment }}</p>

                        @can('update', $comment)


                            <form method="POST"
                                  action="{{ route('comments.update', $comment->id) }}"
                                  class="mt-3 d-none"
                                  id="comment-form-{{ $comment->id }}">
                                @csrf
                                @method('PUT')

                                <textarea name="comment" class="form-control mb-3" rows="1">{{ $comment->comment }}</textarea>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-accent btn-sm">Save</button>
                                    <button type="button" class="btn btn-ghost btn-sm"
                                            onclick="toggleEdit({{ $comment->id }})">
                                        Cancel
                                    </button>
                                </div>
                            </form>
                        @endcan
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">No comments yet.</p>
            @endforelse
        </div>
    </div>
@endsection

