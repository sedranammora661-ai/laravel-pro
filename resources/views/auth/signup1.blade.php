@extends('layouts.app')

@section('title','Sign Up1')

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
                    <form method="POST" action="{{ route('signup.step1.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label text-muted">Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="{{ old('email') }}" placeholder="you@example.com">
                            @error('email')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••">
                            @error('password')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••">
                        </div>

                        <button class="btn btn-accent w-100">Continue</button>

                        <div class="text-center mt-3">
                            <a class="text-decoration-none" style="color:#FF8A00;" href="{{ route('login') }}">
                                Already have an account? Login
                            </a>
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
