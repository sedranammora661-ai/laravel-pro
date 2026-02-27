@extends('layouts.app')
@section('title','Tags')

@section('content')
    <div class="container py-4">



            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <h2 class="m-0 fw-bold" style="color:#FF8A00;">Tags</h2>
                    <div class="text-muted small mt-1">Manage tags (name only)</div>
                </div>

                <a href="{{ route('tags.create') }}" class="btn btn-accent">
                    +Add Tag
                </a>
        </div>

<br>
        @if($tags->isEmpty())
            <div class="glass p-4">
                <div class="text-muted">No tags yet.</div>
            </div>
        @else
            <div class="row g-3">
                @foreach($tags as $tag)
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="glass p-4 h-100 d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge badge-accent">#</span>
                                <span class="fw-semibold">{{ $tag->name }}</span>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="{{ route('tags.edit', $tag->id) }}" class="btn btn-ghost btn-sm">
                                    Edit
                                </a>

                                <form method="POST" action="{{ route('tags.destroy', $tag->id) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-ghost btn-sm" style="border-color: rgba(255,0,0,.25);">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
@endsection
