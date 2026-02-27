
@extends('layouts.app')

@section('title','Posts')

@section('content')
    <div class="container py-5">
   <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h1 class="m-0 fw-bold" style="color:#FF8A00;">All Posts</h1>
                <div class="text-secondary mt-1">Browse approved posts</div>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('posts.create') }}"
                   class="btn fw-semibold"
                   style="
                    background:#FF8A00;
                    color:#0B0B0F;
                    border-radius:12px;
                    box-shadow: 0 14px 30px rgba(255,138,0,.22);
               ">
                    + Create Post
                </a>

                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit"
                            class="btn fw-semibold"
                            style="
                            background:transparent;
                            color:#FF8A00;
                            border:1px solid rgba(255,138,0,.45);
                            border-radius:12px;
                        ">
                        Logout
                    </button>
                </form>
            </div>
        </div>


        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif


        <div class="row g-4">
            @forelse($posts as $post)
                <div class="col-12 col-md-6 col-lg-4">

                    <div class="h-100" style="
                    border-radius:18px;
                    background: rgba(10,10,14,.86);
                    border: 1px solid rgba(255,138,0,.25);
                    box-shadow: 0 18px 60px rgba(0,0,0,.60);
                    overflow:hidden;
                ">


                        <div style="
                        height: 4px;
                        background: linear-gradient(90deg, rgba(255,138,0,1), rgba(255,138,0,.2));
                    "></div>

                        <div class="p-4 d-flex flex-column h-100">

                            <div class="d-flex align-items-start justify-content-between gap-2">
                                <h5 class="m-0 fw-bold" style="color:#FF8A00; line-height:1.2;">
                                    {{ $post->title }}
                                </h5>

                                <span class="badge"
                                      style="
                                    background: rgba(255,138,0,.12);
                                    color:#FF8A00;
                                    border: 1px solid rgba(255,138,0,.25);
                                    border-radius: 999px;
                                  ">
                                Post
                            </span>
                            </div>

                            <div class="mt-3 d-flex align-items-center gap-2">
                                <div style="
                                width:34px;height:34px;border-radius:50%;
                                background: rgba(255,138,0,.12);
                                border: 1px solid rgba(255,138,0,.25);
                                display:flex;align-items:center;justify-content:center;
                                color:#FF8A00;font-weight:700;
                            ">
                                    {{ strtoupper(substr($post->user->name,0,1)) }}
                                </div>

                                <div class="flex-grow-1">
                                    <div class="text-light fw-semibold" style="opacity:.92;">


                                        {{ $post->user->name }}
                                    </div>
                                    <div class="text-secondary small">
                                        {{ optional($post->created_at)->format('M d, Y') }}
                                    </div>
                                </div>
                            </div>

                            <div class="my-3" style="
                            height:1px;
                            background: linear-gradient(90deg, transparent, rgba(255,138,0,.25), transparent);
                        "></div>



                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <a href="{{ route('posts.show', $post->id) }}"
                                   class="btn fw-semibold"
                                   style="
                                    background:transparent;
                                    color:#FF8A00;
                                    border:1px solid rgba(255,138,0,.45);
                                    border-radius:12px;
                               ">
                                    View Post
                                </a>

                                <span class="text-secondary small">
                                #{{ $post->id }}
                            </span>
                            </div>

                        </div>
                    </div>

                </div>
            @empty
                <div class="col-12">
                    <div class="p-5 text-center" style="
                    border-radius:18px;
                    background: rgba(10,10,14,.86);
                    border: 1px solid rgba(255,138,0,.20);
                    box-shadow: 0 18px 60px rgba(0,0,0,.45);
                ">
                        <div class="fw-bold mb-1" style="color:#FF8A00;">No posts yet</div>
                        <div class="text-secondary">Create the first post to see it here.</div>
                    </div>
                </div>
            @endforelse
        </div>

    </div>
@endsection
