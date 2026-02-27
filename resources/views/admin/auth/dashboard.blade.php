
@extends('layouts.app')
@section('title','Admin Dashboard')

@section('content')

    <div class="mt-4">



            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h1 class="fw-bold m-0" style="color:#FF8A00">Admin Dashboard</h1><br>
                    <div class="text-muted small mt-1">
                        Manage posts, users, categories and tags
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-ghost btn-sm">
                        Logout
                    </button>
                </form>

        </div>
<br><br>


        <div class="glass p-4 p-md-5">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold m-0">
                    Pending Posts
                </h4>

                <span class="badge badge-accent px-3 py-2">
                {{ $posts->count() }} pending
            </span>
            </div>

            @if($posts->isEmpty())
                <div class="text-center text-muted py-5">
                    No pending posts
                </div>
            @else

                <div class="row g-4">

                    @foreach($posts as $post)
                        <div class="col-md-6 col-xl-4">

                            <div class="glass p-4 h-100 d-flex flex-column">

                                <div class="mb-3">
                                    <h5 class="fw-bold mb-1">
                                        {{ $post->title }}
                                    </h5>

                                    <div class="text-muted small">
                                        By {{ $post->user->name }}
                                    </div>

                                    @if($post->category)
                                        <div class="mt-2">
                                        <span class="badge badge-accent">
                                            {{ $post->category->title }}
                                        </span>
                                        </div>
                                    @endif
                                </div>

                                <div class="text-muted small flex-grow-1">
                                    {{ \Illuminate\Support\Str::limit($post->content, 120) }}
                                </div>

                                <div class="d-flex gap-2 mt-4">

                                    <form method="POST"
                                          action="{{ route('admin.posts.approve', $post->id) }}"
                                          class="flex-fill">
                                        @csrf
                                        @method('PUT')


                                        <button class="btn btn-accent btn-sm w-100">
                                            Approve
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('admin.posts.reject', $post->id) }}"
                                          class="flex-fill">
                                        @csrf
                                        @method('PUT')

                                        <button class="btn btn-ghost btn-sm w-100">
                                            Reject
                                        </button>
                                    </form>

                                </div>

                            </div>

                        </div>
                    @endforeach

                </div>

            @endif

        </div>

    </div>

@endsection
