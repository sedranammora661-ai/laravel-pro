Sedra Nammora, [2/21/2026 3:41 AM]
@extends('layouts.app')
@section('title','Users')

@section('content')
    @php
        $canManageUsers = auth()->check() && auth()->user()->is_admin && auth()->user()->is_locked;
    @endphp


    <div class="container mt-4">
        <div>
            <h1 class="m-0 fw-bold" style="color:#FF8A00;">Users Management</h1>
            <div class="text-secondary mt-1">Admins & users list</div>
        </div><br>
                <div>

                    <span class="badge badge-accent px-3 py-2">{{ $users->count() }} users</span><br>
                </div>
        <br>
        <div class="glass p-3 p-md-4">
            <div class="table-responsive">
                <table class="table table-bordered align-middle app-table">
                    <thead>
                    <tr>
                        <th style="width:70px;">#</th>
                        <th>User</th>
                        <th>Email</th>
                        <th style="width:140px;">Role</th>
                        <th class="text-end" style="width:200px;">Actions</th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($users as $u)
                        <tr>
                            <td class="fw-semibold">{{ $u->id }}</td>

                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img
                                        src="{{ asset('images/users/'.$u->image) }}"
                                        width="38" height="38"
                                        class="rounded-circle"
                                        style="object-fit:cover;border:1px solid rgba(255,138,0,.25);"
                                        onerror="this.style.display='none'"
                                    >
                                    <span class="fw-semibold">{{ $u->name }}</span>
                                </div>
                            </td>

                            <td class="muted-cell">{{ $u->email }}</td>

                            <td>
                                @if($u->hasRole('admin'))
                                    <span class="badge badge-accent px-3 py-2">Admin</span>
                                @else
                                    <span class="badge px-3 py-2"
                                          style="background: rgba(255,255,255,.04);
                                             border: 1px solid rgba(255,138,0,.18);
                                             color: var(--text);">
                                    User
                                </span>
                                @endif
                            </td>

                            <td class="text-end">

                                @if($u->is_locked)
                                    <span class="muted-cell small">Locked</span>

                                @elseif(!$canManageUsers)
                                    <span class="muted-cell small">View only</span>

                                @else


                                    @if($u->hasRole('admin'))
                                        <form method="POST" action="{{ route('users.makeUser', $u->id) }}" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-ghost btn-sm">Make User</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('users.makeAdmin', $u->id) }}" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-accent btn-sm">Make Admin</button>
                                        </form>
                                    @endif
                                @endif

                            </td>
                        </tr>
                    @endforeach
                    </tbody>

                </table>
            </div>
        </div>

    </div>
@endsection
