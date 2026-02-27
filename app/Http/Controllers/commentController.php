<?php

namespace App\Http\Controllers;

use App\Models\comment;
use App\Models\post;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class commentController extends Controller
{
    use AuthorizesRequests;

    public function store(Request $request, post $post)
    {
        $request->validate([
            'comment' => 'required|string',
        ]);

        comment::create([
            'comment' => $request->comment,
            'user_id' => auth()->id(),
            'post_id' => $post->id,
        ]);

        return back();
    }

    public function edit(comment $comment)
    {
     $this->authorize('update', $comment);
     return view('posts.editComment',['comment'=>$comment,'postId'=>$comment->post_id]);
    }

    public function update(Request $request, comment $comment)
    {
        $this->authorize('update', $comment);

        $request->validate([
            'comment' => 'required|string',
        ]);

        $comment->update([
            'comment' => $request->comment,
        ]);

        return redirect()->route('posts.show',$comment->post_id);
    }

    public function destroy(comment $comment)
    {
        $this->authorize('delete', $comment);

        $comment->delete();

        return back();
    }
}
