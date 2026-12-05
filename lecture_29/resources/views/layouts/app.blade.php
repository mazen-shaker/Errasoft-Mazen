<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mazen Blog')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/blog.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="navbar blog-navbar">
        <div class="container navbar-inner">
            <span class="navbar-brand blog-brand">
                <span class="brand-mark">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M5 19V7.5A2.5 2.5 0 0 1 7.5 5H19v14H7.5A2.5 2.5 0 0 1 5 16.5V19Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                        <path d="M5 16.5A2.5 2.5 0 0 1 7.5 14H19" stroke="currentColor" stroke-width="1.8"/>
                    </svg>
                </span>
                Mazen<span>Blog</span>
            </span>
            <a class="nav-home-link" href="{{ url('/') }}">Home</a>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="blog-footer">
        <div class="container">
            <p>All Rights Reserved to MazenShaker | In Collaboration with Errasoft</p>
        </div>
    </footer>
</body>
</html>
