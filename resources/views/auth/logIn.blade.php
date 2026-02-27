@extends('layouts.app')

@section('title','Log In')

@section('content')
    <div class="container min-vh-100 d-flex justify-content-center align-items-center py-5">
        <div class="col-12 col-sm-10 col-md-6 col-lg-4">

            <div class="p-0" style="
            border-radius: 18px;
            box-shadow: 0 18px 60px rgba(0,0,0,.65);
            border: 1px solid rgba(255,138,0,.35);
            overflow: hidden;
            background: rgba(10,10,14,.86);
        ">

                <div class="p-4 text-center" style="
                background: rgba(0,0,0,.75);
                border-bottom: 1px solid rgba(255,138,0,.18);
            ">
                    <div class="fw-bold fs-4" style="color:#FF8A00;">LogIn</div>
                    <div class="text-muted small mt-1">Welcome back</div>
                </div>

                <div class="p-4">
                    <form method="POST" action="{{ route('login.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label text-muted">Email</label>
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                placeholder="you@example.com"
                                required
                                style="
                                background:#07070A;
                                color:#fff;
                                border: 1px solid rgba(255,138,0,.35);
                                border-radius: 12px;
                                box-shadow: inset 0 0 0 9999px rgba(0,0,0,0);
                            "
                            >
                            @error('email')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted">Password</label>
                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="••••••••"
                                required
                                style="
                                background:#07070A;
                                color:#fff;
                                border: 1px solid rgba(255,138,0,.35);
                                border-radius: 12px;
                                box-shadow: inset 0 0 0 9999px rgba(0,0,0,0);
                            "
                            >
                            @error('password')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>

                        <button
                            class="btn w-100 fw-bold"
                            type="submit"
                            style="
                            background:#FF8A00;
                            color:#0B0B0F;
                            border-radius: 12px;
                            box-shadow: 0 14px 30px rgba(255,138,0,.22);
                        "
                        >
                            Log In
                        </button>
                    </form>

                    <div class="my-4" style="
                    height:1px;
                    background: linear-gradient(90deg, transparent, rgba(255,138,0,.35), transparent);
                "></div>

                    <div class="text-center">
                        <span class="text-secondary">No account?</span>
                        <a href="{{ route('signup') }}" style="color:#FF8A00;" class="fw-semibold text-decoration-none">
                            Sign up
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection
