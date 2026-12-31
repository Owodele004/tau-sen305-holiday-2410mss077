<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // Add a comment to a published post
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

        $post->comments()->create([
            'user_id' => auth()->id(),
            'body' => $validated['body'],
        ]);

        return redirect()
            ->route('posts.show', $post->slug)
            ->with('success', 'Your comment has been added!');
    }

    // Delete a comment owned by the authenticated user
    public function destroy(Comment $comment)
    {
        abort_unless(
            $comment->user_id === auth()->id(),
            403
        );

        $postSlug = $comment->post->slug;

        $comment->delete();

        return redirect()
            ->route('posts.show', $postSlug)
            ->with('success', 'Your comment has been deleted!');
    }
}
