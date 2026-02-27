@extends('layouts.app')

@section('title','Sign Up 2')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">


            <div class="glass p-0" style="
            border-radius: 18px;
            box-shadow: 0 18px 60px rgba(0,0,0,.65);
            border: 1px solid rgba(255,138,0,.35);
            overflow: hidden;
        ">


                <div class="p-4" style="
                background: rgba(10,10,14,.75);
                border-bottom: 1px solid rgba(255,138,0,.18);
            ">
                    <h4 class="m-0 fw-bold text-white">
                        Sign Up <span class="text-muted"></span>
                    </h4>
                    <div class="text-muted small mt-1"></div>
                </div>


                <div class="p-4">
                    <div class="text-muted small mb-3">
                        Email:
                        <span style="color:#FF8A00;" class="fw-bold">
                        {{ session('signup.email') }}
                    </span>
                    </div>

                    <form method="POST" action="{{ route('signup.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label text-muted">Name</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name') }}" placeholder="Your name">
                            @error('name')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted">Image</label>
                            <input type="file" name="image" class="form-control">
                            @error('image')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('signup') }}" class="btn btn-ghost w-50">Back</a>
                            <button class="btn btn-accent w-50">Create Account</button>
                        </div>
                    </form>
                </div>

            </div>


            <div style="
            height: 1px;
            margin-top: 18px;
            background: linear-gradient(90deg, transparent, rgba(255,138,0,.35), transparent);
        "></div>

        </div>
    </div>
@endsection
`0
