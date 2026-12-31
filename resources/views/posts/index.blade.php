
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Posts | SEN305 Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">SEN305 Blog</a>
        <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm">Back to Home</a>
    </div>
</nav>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">My Posts</h2>
            <p class="text-muted mb-0">Manage your blog articles.</p>
        </div>

        <a href="{{ route('my-posts.create') }}" class="btn btn-primary">
            + Create New Post
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($posts->count())
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Date Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($posts as $post)
                            <tr>
                                <td class="fw-semibold">{{ $post->title }}</td>

                                <td>{{ $post->category->name }}</td>

                                <td>
                                    @if($post->status === 'published')
                                        <span class="badge bg-success">Published</span>
                                    @else
                                        <span class="badge bg-secondary">Draft</span>
                                    @endif
                                </td>

                                <td>{{ $post->created_at->format('M d, Y') }}</td>

                                <td>
                                    <a href="{{ route('my-posts.edit', $post->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>

                                    <form action="{{ route('my-posts.destroy', $post->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Delete this post?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            {{ $posts->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="card border-0 shadow-sm p-5 text-center">
            <h5>You haven't created any posts yet.</h5>
            <p class="text-muted">Start sharing your ideas with the world.</p>

            <div>
                <a href="{{ route('my-posts.create') }}" class="btn btn-primary">
                    Create Your First Post
                </a>
            </div>
        </div>
    @endif

</div>

</body>
</html>
