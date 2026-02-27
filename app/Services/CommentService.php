<?php


namespace App\Services;

use App\Models\comment;
use App\Models\post;
use App\Models\User;

class CommentService
{
    public function create(User $user, post $post, string $text): comment
    {
        return comment::create([
            'comment' => $text,
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);
    }

    public function update(User $user, comment $comment, string $text): comment
    {
        if ((int)$comment->user_id !== (int)$user->id) {
            abort(403, 'Forbidden');
        }

        $comment->update(['comment' => $text]);
        return $comment;
    }

    public function delete(User $user, comment $comment): void
    {

        $comment->loadMissing('post');

        $isCommentOwner = (int)$comment->user_id === (int)$user->id;
        $isPostOwner = $comment->post && (int)$comment->post->user_id === (int)$user->id;

        if (!$isCommentOwner && !$isPostOwner) {
            abort(403, 'Forbidden');
        }

        $comment->delete();
    }
}
