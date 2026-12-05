@extends('layouts.app')

@section('title', 'Home | Mazen Blog')

@section('content')
    <section class="hero">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-7">
                    <span class="eyebrow">Stories, ideas and inspiration</span>
                    <h1 class="hero-title">A thoughtful space for <span>modern ideas.</span></h1>
                    <p class="hero-text">Discover the latest articles, explore new perspectives, and enjoy a clean reading experience built around what matters.</p>
                </div>
                <div class="col-lg-5">
                    <div class="search-card">
                        <span class="eyebrow">Explore the blog</span>
                        <h2 class="search-title">Find your next read</h2>
                        <form action="{{ route('search') }}" method="post" class="search-form">
                            @csrf
                            <div class="input-group">
                                <input type="text" name="data" class="form-control" placeholder="Search posts" required>
                                <button type="submit" class="btn btn-brand">Search</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="posts-section">
        <div class="container">
            <div class="section-heading">
                <div>
                    <span class="eyebrow">Latest posts</span>
                    <h2>Fresh from the blog</h2>
                </div>
                <span class="post-count">
                    {{ $posts->count() }}
                    {{ $posts->count() == 1 ? 'post' : 'posts' }}
                </span>
            </div>

            <div class="search-card category-filter">
                <form action="{{ route('filter') }}" method="post" class="category-filter-form">
                    @csrf
                    <span class="eyebrow">Filter by category</span>
                    <div class="row g-3 align-items-end mt-1">
                        <div class="col-md-9 col-lg-10">
                            <label for="category" class="visually-hidden">Category</label>
                            <select name="category" id="category" class="form-select">
                                <option value="">All categories</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->name }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-lg-2 d-grid">
                            <button type="submit" class="btn btn-brand">Filter</button>
                        </div>
                    </div>
                </form>
            </div>

            @if ($posts->isNotEmpty())
                <div class="row g-4">
                    @foreach ($posts as $post)
                        <div class="col-md-6 col-xl-4">
                            <article class="post-card h-100">
                                <div class="post-card-body">
                                    <div class="post-card-meta">
                                        @if ($post->category)
                                            <span class="badge-category">{{ $post->category->name }}</span>
                                        @endif

                                        @if ($post->created_at)
                                            <span class="post-date">{{ $post->created_at->format('M d, Y') }}</span>
                                        @endif
                                    </div>

                                    <h3 class="post-title">
                                        <a href="{{ route('show', $post->id) }}">{{ $post->title }}</a>
                                    </h3>

                                    <p class="post-excerpt">
                                        {{ substr(strip_tags($post->content), 0, 150) }}
                                    </p>

                                    @if ($post->tag->isNotEmpty())
                                        <div class="tag-list">
                                            @foreach ($post->tag->take(3) as $tag)
                                                <span class="tag-pill">{{ $tag->name }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <div class="post-card-footer">
                                    <a href="{{ route('show', $post->id) }}" class="read-more">
                                        Read article
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <svg width="44" height="44" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M5 19V7.5A2.5 2.5 0 0 1 7.5 5H19v14H7.5A2.5 2.5 0 0 1 5 16.5V19Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                        <path d="M5 16.5A2.5 2.5 0 0 1 7.5 14H19" stroke="currentColor" stroke-width="1.5"/>
                    </svg>
                    <h3>No posts yet</h3>
                    <p>New stories will appear here as soon as they are published.</p>
                </div>
            @endif
        </div>
    </section>
@endsection

