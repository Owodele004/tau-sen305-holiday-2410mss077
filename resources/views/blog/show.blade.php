
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} | SEN305 Blog</title>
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
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">

                    <span class="badge bg-primary mb-3">
                        {{ $post->category->name }}
                    </span>

                    <h1 class="fw-bold mb-3">{{ $post->title }}</h1>

                    <p class="text-muted small mb-4">
                        By {{ $post->user->name }}
                        |
                        {{ $post->published_at->format('F d, Y') }}
                        |
                        {{ $post->comments_count }} comments
                    </p>

                    <hr>

                    <div class="fs-5" style="line-height: 1.8;">
                        {!! nl2br(e($post->body)) !!}
                    </div>

                    <hr class="my-5">

                    <h3 class="fw-bold mb-4">Comments ({{ $post->comments_count }})</h3>

                    @forelse($post->comments as $comment)
                        <div class="border rounded p-3 mb-3 bg-light">
                            <div class="d-flex justify-content-between">
                                <strong>{{ $comment->user->name }}</strong>
                                <small class="text-muted">
                                    {{ $comment->created_at->diffForHumans() }}
                                </small>
                            </div>

                            <p class="mb-0 mt-2">{{ $comment->body }}</p>
                        </div>
                    @empty
                        <p class="text-muted">No comments yet. Be the first to comment!</p>
                    @endforelse

                    @auth
                        <div class="mt-4">
                            <h5>Join the discussion</h5>
                            <p class="text-muted small">
                                Comment submission will be available once we implement comment management.
                            </p>
                        </div>
                    @else
                        <div class="alert alert-info mt-4">
                            <a href="{{ route('login') }}">Login</a> to participate in the discussion.
                        </div>
                    @endauth

                </div>
            </div>

        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
    <p class="mb-0">&copy; {{ date('Y') }} SEN305 Blog. All rights reserved.</p>
</footer>

</body>
</html>
