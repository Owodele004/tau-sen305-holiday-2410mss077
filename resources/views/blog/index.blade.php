
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEN305 Blog | Discover Ideas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">SEN305 Blog</a>

        <div class="ms-auto d-flex align-items-center gap-2">
            @auth
                <span class="text-white me-2">Hello, {{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
            @endauth
        </div>
    </div>
</nav>

<div class="container py-5">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="text-center mb-5">
        <h1 class="fw-bold">Discover Ideas. Share Stories.</h1>
        <p class="text-muted">Explore articles, insights and ideas from our community.</p>
    </div>

    <form method="GET" action="{{ route('home') }}" class="row g-2 mb-4">
        <div class="col-md-8">
            <input type="text" name="search" class="form-control"
                   placeholder="Search articles..." value="{{ request('search') }}">
        </div>

        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->slug }}"
                        {{ request('category') == $category->slug ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-1">
            <button class="btn btn-primary w-100">Go</button>
        </div>
    </form>

    <div class="row g-4">
        @forelse($posts as $post)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">
                            {{ $post->category->name }}
                        </span>

                        <h5 class="card-title fw-bold">
                            <a href="{{ route('posts.show', $post->slug) }}"
                               class="text-decoration-none text-dark">
                                {{ $post->title }}
                            </a>
                        </h5>

                        <p class="card-text text-muted">
                            {{ \Illuminate\Support\Str::limit(strip_tags($post->body), 130) }}
                        </p>

                        <div class="small text-muted">
                            By {{ $post->user->name }}
                            <span class="mx-1">|</span>
                            {{ $post->published_at->format('M d, Y') }}
                            <span class="mx-1">|</span>
                            {{ $post->comments_count }} comments
                        </div>
                    </div>

                    <div class="card-footer bg-white border-0">
                        <a href="{{ route('posts.show', $post->slug) }}"
                           class="btn btn-sm btn-outline-primary">
                            Read Article
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <h4>No articles found</h4>
                <p class="text-muted">Try another search or category.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $posts->links('pagination::bootstrap-5') }}
    </div>

</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
    <p class="mb-0">&copy; {{ date('Y') }} SEN305 Blog. All rights reserved.</p>
</footer>

</body>
</html>
