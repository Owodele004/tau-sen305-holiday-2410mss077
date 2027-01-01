<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Comment;
use App\Http\Resources\CommentResource;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        abort_unless(
            $post->status === 'published'
            && $post->published_at !== null
            && $post->published_at->lte(now()),
            404
        );

        $validated = $request->validate([
            'body' => 'required|string|min:2|max:2000',
        ]);

        $comment = $post->comments()->create([
            'user_id' => auth('api')->id(),
            'body' => $validated['body'],
        ]);

        $comment->load('user');

        return (new CommentResource($comment))
            ->response()
            ->setStatusCode(201);
    }

    public function destroy(Comment $comment)
    {
        abort_unless(
            (int) $comment->user_id === (int) auth('api')->id(),
            403,
            'You are not authorized to delete this comment.'
        );

        $comment->delete();

        return response()->json([
            'message' => 'Comment deleted successfully.',
        ]);
    }
}