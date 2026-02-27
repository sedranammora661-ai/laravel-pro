<?php

namespace App\Services;

use App\Models\Post;
use Illuminate\Support\Facades\DB;

class PostService
{
    public function listApproved()
    {
        return Post::where('status', 'Approved')
            ->with(['user', 'category', 'tags'])
            ->latest()
            ->get();
    }


    public function showApproved(Post $post): Post
    {
        abort_if($post->status !== 'Approved', 404);

        return $post->load([
            'user',
            'category',
            'tags',
            'comments.user',
        ]);
    }

    public function createPost(array $data, int $userId): Post
    {
        return DB::transaction(function () use ($data, $userId) {
            $post = Post::create([
                'title'       => $data['title'],
                'content'     => $data['content'],
                'category_id' => $data['category_id'],
                'user_id'     => $userId,
                'status'      => 'Approved', // إذا بدك موافقة أدمن خليه Pending
            ]);

            if (!empty($data['tag_ids'])) {
                $post->tags()->sync($data['tag_ids']);
            }

            return $post->load(['user','category','tags']);
        });
    }


    public function updatePost(Post $post, array $data): Post
    {
        return DB::transaction(function () use ($post, $data) {
            $post->update([
                'title'       => $data['title'],
                'content'     => $data['content'],
                'category_id' => $data['category_id'],
            ]);

            $post->tags()->sync($data['tag_ids'] ?? []);

            return $post->load(['user','category','tags']);
        });
    }


    public function deletePost(Post $post): void
    {
        DB::transaction(function () use ($post) {
            $post->tags()->detach();
            $post->delete();
        });
    }
}
