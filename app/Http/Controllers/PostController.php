<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    // Display the authenticated user's posts
    public function index()
    {
        $posts = Post::where('user_id', auth()->id())
            ->with('category')
            ->latest()
            ->paginate(10);

        return view('posts.index', compact('posts'));
    }

    // Show the create post form
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('posts.create', compact('categories'));
    }

    // Save a new post
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'body' => 'required|string|min:10',
            'status' => 'required|in:draft,published',
        ]);

        $validated['slug'] = Str::slug($validated['title'])
            . '-' . Str::lower(Str::random(6));

        $validated['published_at'] = $validated['status'] === 'published'
            ? now()
            : null;

        $request->user()->posts()->create($validated);

        return redirect()
            ->route('my-posts.index')
            ->with('success', 'Your post has been created successfully!');
    }

    // Show the edit post form
    public function edit(Post $post)
    {
        abort_unless($post->user_id === auth()->id(), 403);

        $categories = Category::orderBy('name')->get();

        return view('posts.edit', compact('post', 'categories'));
    }

    // Update an existing post
    public function update(Request $request, Post $post)
    {
        abort_unless($post->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'body' => 'required|string|min:10',
            'status' => 'required|in:draft,published',
        ]);

        $validated['slug'] = Str::slug($validated['title'])
            . '-' . Str::lower(Str::random(6));

        $validated['published_at'] = $validated['status'] === 'published'
            ? ($post->published_at ?? now())
            : null;

        $post->update($validated);

        return redirect()
            ->route('my-posts.index')
            ->with('success', 'Your post has been updated successfully!');
    }

    // Delete an existing post
    public function destroy(Post $post)
{
    if ((int) $post->user_id !== (int) auth()->id()) {
        abort(403, 'You are not authorized to delete this post.');
    }

    $post->delete();

    return redirect()
        ->route('my-posts.index')
        ->with('success', 'Your post has been deleted successfully!');
}
}
