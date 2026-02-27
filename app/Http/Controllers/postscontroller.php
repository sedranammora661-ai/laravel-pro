<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostIndexRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Http\JsonResponse;

class postscontroller extends Controller
{
    public function __construct(private readonly PostService $postService) {}

    public function index(PostIndexRequest $request): JsonResponse
    {
        $posts = $this->postService->paginateApproved($request->validated());

        return response()->json([
            'ok' => true,
            'data' => PostResource::collection($posts)->response()->getData(true),
        ]);
    }

    public function show(Post $post): JsonResponse
    {
        $post = $this->postService->getApprovedPostDetails($post);

        return response()->json([
            'ok' => true,
            'data' => new PostResource($post),
        ]);
    }
}
