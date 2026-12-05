@extends('layouts.app')

@section('title', (isset($post->title) ? $post->title : 'Post') . ' | Mazen Blog')

@section('content')
    <section class="page-header">
        <div class="container">
            <a href="/" class="back-link">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M19 12H5M11 18l-6-6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Back to home
            </a>

            <div class="row">
                <div class="col-lg-9">
                    <div class="post-card-meta">
                        @if ($post->category)
                            <span class="badge-category">{{ $post->category->name }}</span>
                        @endif

                        @if ($post->created_at)
                            <span class="post-date">{{ $post->created_at->format('F d, Y') }}</span>
                        @endif
                    </div>

                    <h1 class="article-title">{{ $post->title }}</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="article-section">
        <div class="container">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-8">
                    <article class="article-card">
                        <div class="article-content">{!! nl2br(e($post->content)) !!}</div>
                    </article>
                </div>

                <div class="col-lg-4">
                    <aside class="detail-sidebar">
                        <div class="sidebar-card">
                            <span class="eyebrow">Category</span>
                            <h2 class="sidebar-title">Filed under</h2>

                            @if ($post->category)
                                <span class="category-chip">{{ $post->category->name }}</span>
                            @else
                                <p class="sidebar-empty">Uncategorized</p>
                            @endif
                        </div>

                        <div class="sidebar-card">
                            <div class="sidebar-heading">
                                <div>
                                    <span class="eyebrow">Tags</span>
                                    <h2 class="sidebar-title">Related topics</h2>
                                </div>

                                <span class="tag-count">{{ $post->tag->count() }}</span>
                            </div>

                            @if ($post->tag->isNotEmpty())
                                @foreach ($post->tag as $postTag)
                                    <div class="tag-row">
                                        <span class="tag-pill">{{ $postTag->name }}</span>
                                        <a href="{{ route('remove.tag', [$post->id, $postTag->id]) }}" class="tag-remove">Remove</a>
                                    </div>
                                @endforeach
                            @else
                                <p class="sidebar-empty">No tags yet.</p>
                            @endif

                            @if ($tags->isNotEmpty())
                                <form action="{{ route('add.tag') }}" method="post" class="tag-form">
                                    @csrf

                                    <select name="tag" class="form-select">
                                        @foreach ($tags as $tag)
                                            <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                                        @endforeach
                                    </select>

                                    <input name="id" value="{{ $post->id }}" type="hidden">

                                    <button type="submit" class="btn btn-brand w-100">Add tag</button>
                                </form>
                            @endif
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
@endsection

