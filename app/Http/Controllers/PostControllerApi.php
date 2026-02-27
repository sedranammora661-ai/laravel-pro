<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Http\Request;

class PostControllerApi extends Controller
{
    public function __construct(private PostService $postService) {}

    public function index()
    {
        $posts = $this->postService->listApproved();

        return response()->json([
            'ok' => true,
            'data' => PostResource::collection($posts),
        ]);
    }

    public function show(post $post)
    {
        if ($post->status !== 'Approved') {
            abort(404);
        }

        $post->load([
            'user:id,name,image',
            'category:id,title,image',
            'tags:id,name',
            'comments.user:id,name,image',
        ]);

        return response()->json([
            'ok' => true,
            'data' => new \App\Http\Resources\PostResource($post),
        ]);
    }


    public function store(StorePostRequest $request)
    {
        $post = $this->postService->createPost($request->validated(), $request->user()->id);

        return response()->json([
            'ok' => true,
            'data' => new PostResource($post),
        ], 201);
    }


    public function update(UpdatePostRequest $request, Post $post)
    {
        if ($request->user()->id !== $post->user_id) {
            return response()->json(['ok' => false, 'message' => 'Forbidden'], 403);
        }

        $post = $this->postService->updatePost($post, $request->validated());

        return response()->json([
            'ok' => true,
            'data' => new PostResource($post),
        ]);
    }


    public function destroy(Request $request, Post $post)
    {
        if ($request->user()->id !== $post->user_id) {
            return response()->json(['ok' => false, 'message' => 'Forbidden'], 403);
        }

        $this->postService->deletePost($post);

        return response()->json([
            'ok' => true,
            'message' => 'Deleted',
        ]);
    }
}
