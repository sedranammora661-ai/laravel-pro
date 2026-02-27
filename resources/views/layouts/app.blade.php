
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Blog')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">



    <style>

        .app-table{
            background: transparent !important;
            color: var(--text) !important;
            border-color: rgba(255,138,0,.18) !important;
            margin: 0;
        }
        .app-table thead th{
            background: rgba(255,138,0,.06) !important;
            color: var(--text) !important;
            border-color: rgba(255,138,0,.18) !important;
            padding: 14px 12px;
        }
        .app-table tbody td{
            background: transparent !important;
            color: var(--text) !important;
            border-color: rgba(255,138,0,.12) !important;
            padding: 14px 12px;
        }
        .app-table tbody tr:hover td{
            background: rgba(255,138,0,.06) !important;
        }
        .app-table .muted-cell{ color: var(--muted) !important; }

        :root{
            --bg: #0B0B0F;
            --panel: rgba(18,18,22,.75);
            --panel-solid: #121218;
            --border: rgba(255,138,0,.35);
            --accent: #FF8A00;
            --accent2: #FFB000;
            --text: #EDEDED;
            --muted: rgba(237,237,237,.72);
            --shadow: 0 16px 50px rgba(0,0,0,.55);
        }

        body{
            background:
                radial-gradient(900px 450px at 20% 10%, rgba(255,138,0,.18), transparent 60%),
                radial-gradient(800px 400px at 85% 0%, rgba(255,176,0,.12), transparent 55%),
                radial-gradient(700px 420px at 60% 95%, rgba(255,138,0,.08), transparent 60%),
                var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        .glass{
            background: var(--panel);
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 18px;
        }

        .navbar-glass{
            background: rgba(8,8,12,.65);
            border-bottom: 1px solid rgba(255,138,0,.18);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .brand-dot{
            width: 10px; height: 10px; border-radius: 50%;
            background: var(--accent);
            box-shadow: 0 0 14px rgba(255,138,0,.65);
            display:inline-block;
        }

        .btn-ghost{
            color: var(--text);
            border: 1px solid rgba(255,138,0,.25);
            background: rgba(255,255,255,.02);
            border-radius: 12px;
            padding: .45rem .8rem;
        }
        .btn-ghost:hover{
            background: rgba(255,138,0,.10);
            border-color: rgba(255,138,0,.55);
            color: var(--text);
        }

        .btn-accent{
            border: 0;
            color: #0B0B0F;
            background: linear-gradient(90deg, var(--accent), var(--accent2));
            border-radius: 12px;
            padding: .45rem .85rem;
            box-shadow: 0 10px 28px rgba(255,138,0,.22);
        }
        .btn-accent:hover{
            filter: brightness(1.05);
            box-shadow: 0 12px 34px rgba(255,138,0,.28);
        }

        .form-control, .form-select, textarea{
            background: rgba(255,255,255,.03) !important;
            border: 1px solid rgba(255,138,0,.22) !important;
            color: var(--text) !important;
            border-radius: 12px !important;
        }
        .form-control::placeholder, textarea::placeholder{
            color: rgba(237,237,237,.55);
        }
        .form-control:focus, .form-select:focus, textarea:focus{
            box-shadow: 0 0 0 .2rem rgba(255,138,0,.15) !important;
            border-color: rgba(255,138,0,.55) !important;
        }

        .text-muted{ color: var(--muted) !important; }

        .alert{
            border-radius: 14px;
            border: 1px solid rgba(255,138,0,.2);
            background: rgba(18,18,22,.8);
            color: var(--text);
        }

        .badge-accent{
            background: rgba(255,138,0,.14);
            border: 1px solid rgba(255,138,0,.35);
            color: var(--text);
        }

        .page-wrap{ padding-top: 88px; }
    </style>

    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-glass fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-white d-flex align-items-center gap-2" href="{{ route('posts.index') }}">
            <span class="brand-dot"></span>
            <span>Blog</span>
        </a>


        <div class="d-flex gap-2 align-items-center">
            <a class="btn btn-ghost btn-sm" href="{{ route('posts.index') }}">Posts</a>

            @auth
                @if(auth()->user()->is_admin)
                    <a class="btn btn-ghost btn-sm" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a class="btn btn-ghost btn-sm" href="{{ route('categories.index') }}">Categories</a>
                    <a class="btn btn-ghost btn-sm" href="{{ route('tags.index') }}">Tags</a>
                    <a class="btn btn-ghost btn-sm" href="{{ route('users.index') }}">Users</a>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button class="btn btn-accent btn-sm">Logout</button>
                </form>
            @else
                <a class="btn btn-ghost btn-sm" href="{{ route('login') }}">Login</a>
                <a class="btn btn-accent btn-sm" href="{{ route('signup') }}">Sign Up</a>
            @endauth
        </div>
    </div>
</nav>

<div class="page-wrap">
    <div class="container py-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
