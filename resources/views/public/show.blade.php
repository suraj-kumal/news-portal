@extends('public.layouts.app')

@section('seo_title', $news->seo_title ?? $news->headline)
@section('seo_description', $news->seo_description ?? $news->lead)
@section('seo_keywords', $news->seo_keywords ?? '')
@section('og_image', $news->cover_image ?? '')

@push('styles')
<style>
    /* ── ARTICLE LAYOUT ── */
    .article-wrap {
        max-width: 760px;
        margin: 0 auto;
    }

    /* ── BACK LINK ── */
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.8rem;
        font-weight: 500;
        color: var(--neutral-400);
        text-transform: uppercase;
        letter-spacing: 0.07em;
        margin-bottom: 2.5rem;
        transition: color 0.15s;
    }

    .back-link:hover { color: var(--accent); }

    .back-link svg {
        width: 14px;
        height: 14px;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
        fill: none;
        flex-shrink: 0;
    }

    /* ── ARTICLE HEADER ── */
    .article-header { margin-bottom: 2rem; }

    .article-headline {
        font-family: var(--font-display);
        font-size: clamp(1.6rem, 4vw, 2.4rem);
        font-weight: 600;
        line-height: 1.2;
        color: var(--neutral-900);
        letter-spacing: -0.015em;
        margin-bottom: 1.25rem;
    }

    .article-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.6rem;
        padding-bottom: 1.25rem;
        border-bottom: 1px solid var(--neutral-200);
    }

    .article-byline {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.85rem;
        font-weight: 500;
        color: var(--neutral-800);
    }

    .article-byline svg {
        width: 14px;
        height: 14px;
        stroke: var(--accent);
        stroke-width: 2;
        fill: none;
        flex-shrink: 0;
    }

    .meta-sep-sm {
        width: 3px;
        height: 3px;
        background: var(--neutral-300);
        border-radius: 50%;
    }

    .article-date {
        font-size: 0.82rem;
        color: var(--neutral-400);
    }

    /* ── COVER IMAGE ── */
    .article-cover {
        margin: 1.75rem 0;
        border-radius: 10px;
        overflow: hidden;
        background: var(--neutral-100);
    }

    .article-cover img {
        width: 100%;
        max-height: 480px;
        object-fit: cover;
    }

    /* ── LEAD / STANDFIRST ── */
    .article-lead {
        font-family: var(--font-display);
        font-size: 1.1rem;
        font-weight: 400;
        font-style: italic;
        line-height: 1.65;
        color: var(--neutral-600);
        border-left: 3px solid var(--accent);
        padding-left: 1.25rem;
        margin: 1.75rem 0 2rem;
    }

    /* ── BODY CONTENT ── */
    .article-body {
        font-size: 1.02rem;
        line-height: 1.8;
        color: var(--neutral-800);
    }

    .article-body p { margin-bottom: 1.25rem; }

    .article-body h2 {
        font-family: var(--font-display);
        font-size: 1.3rem;
        font-weight: 600;
        color: var(--neutral-900);
        margin: 2rem 0 0.75rem;
    }

    .article-body h3 {
        font-family: var(--font-display);
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--neutral-900);
        margin: 1.5rem 0 0.5rem;
    }

    .article-body a {
        color: var(--accent);
        text-decoration: underline;
        text-decoration-thickness: 1px;
        text-underline-offset: 2px;
    }

    .article-body a:hover { color: var(--accent-hover); }

    .article-body ul,
    .article-body ol {
        margin-bottom: 1.25rem;
        padding-left: 1.4rem;
    }

    .article-body li { margin-bottom: 0.4rem; }

    .article-body blockquote {
        border-left: 3px solid var(--accent);
        margin: 1.5rem 0;
        padding: 0.75rem 1.25rem;
        background: var(--accent-light);
        border-radius: 0 6px 6px 0;
        font-family: var(--font-display);
        font-style: italic;
        color: var(--neutral-700);
    }

    .article-body img {
        border-radius: 8px;
        margin: 1.5rem auto;
    }

    /* ── CONCLUSION ── */
    .article-conclusion {
        margin-top: 2.5rem;
        padding: 1.5rem;
        background: var(--neutral-100);
        border-radius: 8px;
        font-size: 0.95rem;
        color: var(--neutral-700);
        line-height: 1.7;
        position: relative;
    }

    .article-conclusion::before {
        content: 'Takeaway';
        display: block;
        font-size: 0.7rem;
        font-weight: 500;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--accent);
        margin-bottom: 0.5rem;
    }

    /* ── FOOTER NAV ── */
    .article-footer-nav {
        margin-top: 3rem;
        padding-top: 2rem;
        border-top: 1px solid var(--neutral-200);
    }
</style>
@endpush

@section('content')

<div class="article-wrap">

    <a href="{{ route('news.index') }}" class="back-link">
        <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"></polyline></svg>
        Back to news
    </a>

    <article>
        <header class="article-header">
            <h1 class="article-headline">{{ $news->headline }}</h1>

            <div class="article-meta">
                @if($news->byline)
                    <span class="article-byline">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                        {{ $news->byline }}
                    </span>
                    <span class="meta-sep-sm" aria-hidden="true"></span>
                @endif
                <span class="article-date">{{ $news->created_at->format('d M Y') }}</span>
            </div>
        </header>

        @if($news->cover_image)
            <figure class="article-cover">
                <img src="{{ $news->cover_image }}" alt="{{ $news->headline }}">
            </figure>
        @endif

        @if($news->lead)
            <p class="article-lead">{{ $news->lead }}</p>
        @endif

        <div class="article-body">
            {!! $news->body !!}
        </div>

        @if($news->conclusion)
            <aside class="article-conclusion">{{ $news->conclusion }}</aside>
        @endif
    </article>

    <nav class="article-footer-nav">
        <a href="{{ route('news.index') }}" class="back-link">
            <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"></polyline></svg>
            Back to all news
        </a>
    </nav>

</div>

@endsection
