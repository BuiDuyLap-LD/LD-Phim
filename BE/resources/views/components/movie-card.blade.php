@props(['movie'])

@php
    $rawVideo = $movie->video_url ?: optional($movie->episodes->first())->video_url;
    $previewVideo = '';
    if ($rawVideo && !\App\Models\Movie::isEmbedVideo($rawVideo)) {
        $previewVideo = \App\Models\Movie::resolveMediaUrl($rawVideo) ?? '';
    }
    $metaText = collect([
        $movie->release_year,
        $movie->duration ? $movie->duration . ' phút' : null,
        $movie->categories->pluck('name')->take(2)->implode(', '),
    ])->filter()->implode(' • ');
@endphp

<div class="cw-movie-card-wrap h-100" data-reveal>
    <article class="cw-movie-card"
             data-tilt-card
             data-preview-card
             data-movie-id="{{ $movie->id }}"
             data-movie-title="{{ $movie->title }}"
             data-movie-poster="{{ $movie->posterUrl() }}"
             data-movie-video="{{ $previewVideo }}"
             data-movie-detail="{{ route('movies.show', $movie->slug) }}"
             data-movie-watch="{{ Auth::check() ? route('watch', $movie->slug) : route('login') }}"
             data-movie-meta="{{ $metaText }}">
        <div class="cw-movie-poster">
            <a href="{{ route('movies.show', $movie->slug) }}" class="d-block w-100 h-100 stretched-link" aria-label="Xem chi tiết phim {{ $movie->title }}">
                <img src="{{ $movie->posterUrl() }}" alt="Poster phim {{ $movie->title }}" loading="lazy">
            </a>

            <div class="cw-card-sheen" aria-hidden="true"></div>
            <div class="ld-hold-bar" aria-hidden="true"><span></span></div>

            @if($movie->is_featured)
                <span class="cw-badge-featured"><i class="bi bi-star-fill me-1"></i>Nổi bật</span>
            @endif

            @if($movie->release_year)
                <span class="cw-badge-year">{{ $movie->release_year }}</span>
            @endif

            <div class="cw-poster-overlay">
                <h3 class="cw-poster-title">{{ $movie->title }}</h3>
                <div class="cw-poster-meta">
                    @if($movie->duration)
                        <span><i class="bi bi-clock me-1 text-warning"></i>{{ $movie->duration }} phút</span>
                    @endif
                    @if($movie->categories->isNotEmpty())
                        <span>• {{ $movie->categories->pluck('name')->take(2)->implode(', ') }}</span>
                    @endif
                </div>
                <div class="cw-poster-cta">
                    <span>Xem chi tiết</span>
                    <i class="bi bi-arrow-right"></i>
                </div>
            </div>
        </div>
    </article>
</div>
