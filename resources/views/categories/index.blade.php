@extends('layouts.app')
@section('title','Categories')

@section('content')
    <div class="container py-4">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <h1 class="m-0 fw-bold" style="color:#FF8A00;">Categories</h1>
                    <div class="text-muted small mt-1">name & image</div>
                </div>

                <a href="{{ route('categories.create') }}" class="btn btn-accent">
                    + Add Category
                </a>
            </div>
        </div>


        <div class="row g-4">
            @forelse($categories as $category)
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="glass h-100 overflow-hidden">


                        <div class="position-relative">
                            <img
                                src="{{ asset('images/category/'.$category->image) }}"
                                class="w-100"
                                alt="{{ $category->title }}"
                                style="height:150px; object-fit:cover;"
                                onerror="this.style.display='none'"
                            >

                            <div class="position-absolute top-0 start-0 w-100 h-100"
                                 style="background: linear-gradient(to bottom, rgba(0,0,0,.05), rgba(0,0,0,.55));">
                            </div>


                            <div class="position-absolute bottom-0 start-0 p-3 w-100">
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <h5 class="m-0 fw-bold text-white text-truncate">{{ $category->title }}</h5>
                                    <span class="badge badge-accent">Category</span>
                                </div>
                            </div>
                        </div>


                        <div class="p-3 p-md-4">
                            <div class="d-flex gap-2">
                                <a href="{{ route('categories.edit', $category->id) }}"
                                   class="btn btn-ghost w-50">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('categories.destroy', $category->id) }}"
                                      class="w-50">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-ghost w-100"
                                            style="border-color: rgba(255,60,60,.35);"
                                            onclick="return confirm('Delete this category?')">
                                        Delete
                                    </button>
                                </form>
                            </div>

                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="glass p-5 text-center">
                        <h5 class="fw-bold mb-2">No categories yet</h5>
                        <div class="text-muted mb-3">Create your first category to organize posts.</div>
                        <a href="{{ route('categories.create') }}" class="btn btn-accent">+ Add Category</a>
                    </div>
                </div>
            @endforelse
        </div>

    </div>
@endsection
`0
