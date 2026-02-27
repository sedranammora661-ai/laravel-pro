<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\post;

class AdminController extends Controller
{
    public function dashboard()
    {
        $posts = post::with(['user','category'])
            ->where('status', 'Pending')
            ->latest()
            ->get();

        return view('admin.auth.dashboard', compact('posts'));
    }

    public function approvePost(post $post)
    {
        $post->update(['status' => 'Approved']);
        return back();
    }

    public function rejectPost(post $post)
    {
        $post->update(['status' => 'Rejected']);
        return back();
    }

    public function index()
    {
        $users = User::latest()->get();
        return view('admin.index', compact('users'));
    }

    public function makeAdmin(User $user)
    {

        if ($user->is_locked) {
            return back();
        }
        $user->update(['is_admin' => true]);
        $user->syncRoles(['admin']);
        return back();
    }

    public function makeUser(User $user)
    {

        if ($user->is_locked){
            return back();
        }

        $user->update(['is_admin' => false]);
        $user->syncRoles(['user']);
        return back();
    }
}
