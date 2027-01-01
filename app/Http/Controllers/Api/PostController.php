<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Http\Resources\PostResource;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::with(['user', 'category'])
            ->withCount('comments')
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())

            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('body', 'like', "%{$search}%");
                });
            })

            ->when($request->category, function ($query, $category) {
                $query->whereHas('category', function ($q) use ($category) {
                    $q->where('slug', $category);
                });
            })

            ->latest('published_at')
            ->paginate(10);

        return PostResource::collection($posts);
    }

    public function show(Post $post)
    {
        abort_unless(
            $post->status === 'published'
            && $post->published_at !== null
            && $post->published_at->lte(now()),
            404
        );

        $post->load(['user', 'category', 'comments.user'])
             ->loadCount('comments');

        return new PostResource($post);
    }
    public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'body' => 'required|string|min:10',
        'status' => 'required|in:draft,published',
    ]);

    $validated['slug'] = \Illuminate\Support\Str::slug($validated['title'])
        . '-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));

    $validated['published_at'] = $validated['status'] === 'published'
        ? now()
        : null;

    $post = auth('api')->user()->posts()->create($validated);

    $post->load(['user', 'category'])->loadCount('comments');

    return (new PostResource($post))
        ->response()
        ->setStatusCode(201);
}

public function update(Request $request, Post $post)
{
    abort_unless(
        (int) $post->user_id === (int) auth('api')->id(),
        403,
        'You are not authorized to update this post.'
    );

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'body' => 'required|string|min:10',
        'status' => 'required|in:draft,published',
    ]);

    $validated['slug'] = \Illuminate\Support\Str::slug($validated['title'])
        . '-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));

    $validated['published_at'] = $validated['status'] === 'published'
        ? ($post->published_at ?? now())
        : null;

    $post->update($validated);

    $post->load(['user', 'category'])->loadCount('comments');

    return new PostResource($post);
}

public function destroy(Post $post)
{
    abort_unless(
        (int) $post->user_id === (int) auth('api')->id(),
        403,
        'You are not authorized to delete this post.'
    );

    $post->delete();

    return response()->json([
        'message' => 'Post deleted successfully.',
    ]);
}
}