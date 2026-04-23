@extends('public.layouts.app')

@section('seo_title', config('app.name') . ' - Latest News')
@section('seo_description', 'Latest news and headlines')

@push('styles')
<style>
    /* ── SECTION HEADINGS ── */
    .section-heading {
        font-family: var(--font-display);
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--accent);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }

    .section-heading::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--neutral-200);
    }

    /* ── HEADLINE / FEATURE GRID ── */
    .headline-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5px;
        background: var(--neutral-200);
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 3rem;
    }

    .headline-grid .card-featured {
        grid-column: 1 / -1;
    }

    @media (max-width: 640px) {
        .headline-grid { grid-template-columns: 1fr; }
    }

    /* ── BASE CARD ── */
    .news-card {
        background: #fff;
        display: flex;
        flex-direction: column;
        transition: background 0.15s;
    }

    .news-card:hover { background: #fafaf9; }

    .news-card a { color: inherit; }

    .card-image-wrap {
        overflow: hidden;
        flex-shrink: 0;
    }

    .card-image-wrap img {
        width: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }

    .news-card:hover .card-image-wrap img { transform: scale(1.03); }

    .card-body {
        padding: 1.25rem 1.5rem 1.5rem;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .card-headline {
        font-family: var(--font-display);
        color: var(--neutral-900);
        font-weight: 600;
        line-height: 1.3;
        margin-bottom: 0.6rem;
    }

    .card-featured .card-headline {
        font-size: clamp(1.3rem, 2.5vw, 1.7rem);
    }

    .card-secondary .card-headline {
        font-size: 1.05rem;
    }

    .card-headline a:hover { color: var(--accent); }

    .card-lead {
        color: var(--neutral-600);
        font-size: 0.9rem;
        line-height: 1.6;
        margin-bottom: 0.75rem;
        flex: 1;
    }

    .card-featured .card-lead {
        font-size: 0.95rem;
    }

    .card-meta {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-top: auto;
    }

    .meta-byline {
        font-size: 0.78rem;
        font-weight: 500;
        color: var(--neutral-800);
    }

    .meta-sep {
        width: 3px;
        height: 3px;
        background: var(--neutral-400);
        border-radius: 50%;
        flex-shrink: 0;
    }

    .meta-date {
        font-size: 0.78rem;
        color: var(--neutral-400);
    }

    /* Featured card specifics */
    .card-featured .card-image-wrap { height: 340px; }
    @media (max-width: 768px) { .card-featured .card-image-wrap { height: 220px; } }

    .card-secondary .card-image-wrap { height: 180px; }

    /* ── LATEST NEWS LIST ── */
    .latest-section { margin-top: 1rem; }

    .latest-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1px;
        background: var(--neutral-200);
        border-radius: 10px;
        overflow: hidden;
    }

    .list-card {
        background: #fff;
        display: flex;
        gap: 1rem;
        padding: 1.25rem 1.25rem;
        transition: background 0.15s;
    }

    .list-card:hover { background: #fafaf9; }

    .list-card-image {
        width: 90px;
        height: 72px;
        flex-shrink: 0;
        border-radius: 6px;
        overflow: hidden;
        background: var(--neutral-100);
    }

    .list-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .list-card-body {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
    }

    .list-card-headline {
        font-family: var(--font-display);
        font-size: 0.92rem;
        font-weight: 600;
        line-height: 1.35;
        color: var(--neutral-900);
    }

    .list-card-headline a:hover { color: var(--accent); }

    .list-card-meta {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: auto;
    }

    /* ── PAGINATION ── */
    .pagination-wrap {
        margin-top: 2.5rem;
        display: flex;
        justify-content: center;
    }

    .pagination-wrap nav {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* Override Laravel's default pagination */
    .pagination-wrap .pagination {
        display: flex;
        list-style: none;
        gap: 4px;
        padding: 0;
    }

    .pagination-wrap .pagination li a,
    .pagination-wrap .pagination li span {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 8px;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 500;
        border: 1px solid var(--neutral-200);
        background: #fff;
        color: var(--neutral-600);
        transition: all 0.15s;
    }

    .pagination-wrap .pagination li a:hover {
        border-color: var(--accent);
        color: var(--accent);
        background: var(--accent-light);
    }

    .pagination-wrap .pagination li span[aria-current] {
        background: var(--accent);
        border-color: var(--accent);
        color: #fff;
    }

    /* ── EMPTY STATE ── */
    .empty-state {
        padding: 3rem 1.5rem;
        text-align: center;
        color: var(--neutral-400);
        font-size: 0.9rem;
    }
</style>
@endpush

@section('content')

    {{-- ── Headline News ── --}}
    @if($headlineNews->isNotEmpty())
        <h2 class="section-heading">Top Stories</h2>

        <div class="headline-grid">
            @foreach($headlineNews as $loop_item)
                @php $isFeatured = $loop->first(); @endphp
                <article class="news-card {{ $isFeatured ? 'card-featured' : 'card-secondary' }}">
                    @if($loop_item->cover_image)
                        <div class="card-image-wrap">
                            <img src="{{ $loop_item->cover_image }}" alt="{{ $loop_item->headline }}" loading="{{ $isFeatured ? 'eager' : 'lazy' }}">
                        </div>
                    @endif
                    <div class="card-body">
                        <h3 class="card-headline">
                            <a href="{{ route('news.show', $loop_item->slug) }}">{{ $loop_item->headline }}</a>
                        </h3>
                        @if($loop_item->lead)
                            <p class="card-lead">{{ $loop_item->lead }}</p>
                        @endif
                        <div class="card-meta">
                            @if($loop_item->byline)
                                <span class="meta-byline">{{ $loop_item->byline }}</span>
                                <span class="meta-sep" aria-hidden="true"></span>
                            @endif
                            <span class="meta-date">{{ $loop_item->created_at->format('d M Y') }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    {{-- ── Latest News ── --}}
    <section class="latest-section">
        <h2 class="section-heading">Latest</h2>

        @forelse($latestNews as $item)
            @if($loop->first)
                <div class="latest-list">
            @endif

            <article class="list-card">
                @if($item->cover_image)
                    <div class="list-card-image">
                        <img src="{{ $item->cover_image }}" alt="{{ $item->headline }}" loading="lazy">
                    </div>
                @endif
                <div class="list-card-body">
                    <h3 class="list-card-headline">
                        <a href="{{ route('news.show', $item->slug) }}">{{ $item->headline }}</a>
                    </h3>
                    <div class="list-card-meta">
                        @if($item->byline)
                            <span class="meta-byline" style="font-size:0.75rem;">{{ $item->byline }}</span>
                            <span class="meta-sep" aria-hidden="true"></span>
                        @endif
                        <span class="meta-date">{{ $item->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            </article>

            @if($loop->last)
                </div>
            @endif
        @empty
            <div class="empty-state">No news available yet.</div>
        @endforelse

        <div class="pagination-wrap">
            {{ $latestNews->links() }}
        </div>
    </section>

@endsection
