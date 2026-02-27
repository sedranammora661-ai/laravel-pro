<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\updateCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\comment;
use App\Models\post;
use App\Services\CommentService;
use Illuminate\Http\Request;

class CommentControllerApi extends Controller
{
    public function __construct(private CommentService $commentService) {}

    public function store(StoreCommentRequest $request, post $post)
    {
        $newComment = $this->commentService->create(
            $request->user(),
            $post,
            $request->validated()['comment']
        );

        // رجّع التعليق مع بيانات المستخدم
        $newComment->load('user:id,name,image');

        return response()->json([
            'ok' => true,
            'data' => new CommentResource($newComment),
        ], 201);
    }

    public function update(UpdateCommentRequest $request, comment $comment)
    {
        $updated = $this->commentService->update(
            $request->user(),
            $comment,
            $request->validated()['comment']
        );

        $updated->load('user:id,name,image');

        return response()->json([
            'ok' => true,
            'data' => new CommentResource($updated),
        ]);
    }

    public function destroy(Request $request, comment $comment)
    {
        $this->commentService->delete($request->user(), $comment);

        return response()->json([
            'ok' => true,
            'message' => 'Deleted',
        ]);
    }
}
