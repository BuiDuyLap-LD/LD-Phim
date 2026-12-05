@extends('layouts.app')

@section('title', 'LD-Phim — Khám phá & Xem phim trực tuyến')

@section('content')
    @php
        $deckMovies = $featuredMovies->merge($latestMovies)->unique('id')->take(7)->values();
        $waterfallPool = ($waterfallMovies ?? collect())->isNotEmpty()
            ? $waterfallMovies->values()
            : $featuredMovies->merge($latestMovies)->unique('id')->values();
    @endphp

    @if($deckMovies->isNotEmpty())
        <section class="cw-3d-stage-section" data-scroll-fade="tall">
            <div class="cw-hero-orb cw-hero-orb-1" aria-hidden="true"></div>
            <div class="cw-hero-orb cw-hero-orb-2" aria-hidden="true"></div>

            <div class="container position-relative text-center">
                <h1 class="cw-3d-headline mb-3">Điện Ảnh Trong Chuyển Động</h1>

                <div class="d-flex justify-content-center gap-2 mb-2">
                    <a href="{{ route('movies.index') }}" class="btn btn-cw-primary btn-sm px-4" data-magnetic>
                        Khám phá tất cả phim <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <!-- 3D Fanned Arc Carousel -->
                <div class="cw-3d-deck-viewport" data-3d-deck tabindex="0" aria-label="Danh sách phim 3D có thể lướt">
                    <button type="button" class="cw-deck-nav-btn cw-deck-nav-prev" data-deck-prev aria-label="Phim trước">
                        <i class="bi bi-chevron-left"></i>
                    </button>

                    <div class="cw-3d-deck">
                        @foreach($deckMovies as $movie)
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
                            <div class="cw-3d-deck-card"
                                 data-movie-url="{{ route('movies.show', $movie->slug) }}"
                                 data-preview-card
                                 data-movie-id="{{ $movie->id }}"
                                 data-movie-title="{{ $movie->title }}"
                                 data-movie-poster="{{ $movie->posterUrl() }}"
                                 data-movie-video="{{ $previewVideo }}"
                                 data-movie-detail="{{ route('movies.show', $movie->slug) }}"
                                 data-movie-watch="{{ Auth::check() ? route('watch', $movie->slug) : route('login') }}"
                                 data-movie-meta="{{ $metaText }}">
                                <img src="{{ $movie->posterUrl() }}" alt="Poster phim {{ $movie->title }}" draggable="false">
                                <div class="cw-card-sheen" aria-hidden="true"></div>
                                <div class="ld-hold-bar" aria-hidden="true"><span></span></div>

                                @if($movie->is_featured)
                                    <span class="cw-badge-featured"><i class="bi bi-star-fill me-1"></i>Nổi bật</span>
                                @endif

                                @if($movie->release_year)
                                    <span class="cw-badge-year">{{ $movie->release_year }}</span>
                                @endif

                                <div class="cw-poster-overlay text-start">
                                    <h2 class="cw-poster-title">{{ $movie->title }}</h2>
                                    <div class="cw-poster-meta">
                                        @if($movie->duration)
                                            <span><i class="bi bi-clock me-1 text-warning"></i>{{ $movie->duration }} phút</span>
                                        @endif
                                        @if($movie->categories->isNotEmpty())
                                            <span>• {{ $movie->categories->pluck('name')->take(2)->implode(', ') }}</span>
                                        @endif
                                    </div>
                                    <div class="cw-poster-cta">
                                        <span>Nhấn để xem chi tiết</span>
                                        <i class="bi bi-play-circle-fill"></i>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" class="cw-deck-nav-btn cw-deck-nav-next" data-deck-next aria-label="Phim tiếp theo">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>

                <div class="cw-deck-controls">
                    <div class="cw-deck-dots">
                        @foreach($deckMovies as $idx => $movie)
                            <button type="button" class="cw-deck-dot" data-deck-dot aria-label="Chọn phim {{ $idx + 1 }}: {{ $movie->title }}"></button>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if($waterfallPool->isNotEmpty())
        @php
            $columnConfigs = [
                ['duration' => '44s', 'delay' => '-6s',  'ratios' => ['cw-wf-ratio-tall', 'cw-wf-ratio-wide', 'cw-wf-ratio-square', 'cw-wf-ratio-portrait', 'cw-wf-ratio-landscape', 'cw-wf-ratio-tall']],
                ['duration' => '38s', 'delay' => '-19s', 'ratios' => ['cw-wf-ratio-square', 'cw-wf-ratio-tall', 'cw-wf-ratio-landscape', 'cw-wf-ratio-wide', 'cw-wf-ratio-portrait', 'cw-wf-ratio-square']],
                ['duration' => '48s', 'delay' => '-12s', 'ratios' => ['cw-wf-ratio-wide', 'cw-wf-ratio-portrait', 'cw-wf-ratio-tall', 'cw-wf-ratio-landscape', 'cw-wf-ratio-square', 'cw-wf-ratio-portrait']],
                ['duration' => '41s', 'delay' => '-27s', 'ratios' => ['cw-wf-ratio-portrait', 'cw-wf-ratio-landscape', 'cw-wf-ratio-wide', 'cw-wf-ratio-tall', 'cw-wf-ratio-square', 'cw-wf-ratio-landscape']],
            ];
            $poolCount = $waterfallPool->count();
            $itemsPerCol = max(6, $poolCount);
        @endphp

        <section class="cw-waterfall-section" aria-label="Danh sách phim LD-Phim">
            <div class="container">
                <div class="cw-section-header" data-scroll-fade>
                    <h2 class="cw-section-title">Danh sách phim LD-Phim</h2>
                </div>
            </div>
            <div class="container-fluid px-3 px-lg-4">
                <div class="cw-waterfall-stage" data-waterfall-stage data-scroll-fade="tall">
                    <div class="cw-waterfall-viewport">
                        <div class="cw-waterfall-grid">
                            @foreach($columnConfigs as $colIndex => $colCfg)
                                @php
                                    $colItems = [];
                                    for ($slot = 0; $slot < $itemsPerCol; $slot++) {
                                        $movieIdx = ($slot + $colIndex) % $poolCount;
                                        $ratioClass = $colCfg['ratios'][$slot % count($colCfg['ratios'])];
                                        $colItems[] = [
                                            'movie' => $waterfallPool[$movieIdx],
                                            'ratio' => $ratioClass,
                                        ];
                                    }
                                @endphp
                                <div class="cw-waterfall-col cw-wf-col-{{ $colIndex }}">
                                    <div class="cw-waterfall-track" style="--wf-duration: {{ $colCfg['duration'] }}; --wf-delay: {{ $colCfg['delay'] }};">
                                        @for($copy = 0; $copy < 2; $copy++)
                                            <div class="cw-waterfall-group" @if($copy === 1) aria-hidden="true" @endif>
                                                @foreach($colItems as $item)
                                                    @php
                                                        $wfMovie = $item['movie'];
                                                        $wfRawVideo = $wfMovie->video_url ?: optional($wfMovie->episodes->first())->video_url;
                                                        $wfPreviewVideo = '';
                                                        if ($wfRawVideo && !\App\Models\Movie::isEmbedVideo($wfRawVideo)) {
                                                            $wfPreviewVideo = \App\Models\Movie::resolveMediaUrl($wfRawVideo) ?? '';
                                                        }
                                                        $wfMeta = collect([
                                                            $wfMovie->release_year,
                                                            $wfMovie->duration ? $wfMovie->duration . ' phút' : null,
                                                            $wfMovie->categories->pluck('name')->take(2)->implode(', '),
                                                        ])->filter()->implode(' • ');
                                                    @endphp
                                                    <article class="cw-waterfall-card {{ $item['ratio'] }}"
                                                             role="button"
                                                             tabindex="{{ $copy === 0 ? '0' : '-1' }}"
                                                             aria-label="Dừng và xem nhanh {{ $wfMovie->title }}"
                                                             data-waterfall-card
                                                             data-movie-id="{{ $wfMovie->id }}"
                                                             data-movie-title="{{ $wfMovie->title }}"
                                                             data-movie-poster="{{ $wfMovie->posterUrl() }}"
                                                             data-movie-video="{{ $wfPreviewVideo }}"
                                                             data-movie-detail="{{ route('movies.show', $wfMovie->slug) }}"
                                                             data-movie-watch="{{ Auth::check() ? route('watch', $wfMovie->slug) : route('login') }}"
                                                             data-movie-meta="{{ $wfMeta }}">
                                                        <img src="{{ $wfMovie->posterUrl() }}" alt="Poster phim {{ $wfMovie->title }}" loading="lazy" draggable="false">

                                                        @if($wfMovie->release_year)
                                                            <span class="cw-wf-year-pill">{{ $wfMovie->release_year }}</span>
                                                        @endif

                                                        <div class="cw-wf-card-overlay">
                                                            <h3 class="cw-wf-card-title">{{ $wfMovie->title }}</h3>
                                                            @if($wfMeta)
                                                                <div class="cw-wf-card-meta">{{ $wfMeta }}</div>
                                                            @endif
                                                            <div class="cw-wf-play-hint">
                                                                <i class="bi bi-play-circle-fill"></i>
                                                                <span>Click xem short</span>
                                                            </div>
                                                        </div>
                                                    </article>
                                                @endforeach
                                            </div>
                                        @endfor
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <div class="container py-5">
        @if($featuredMovies->isEmpty() && $latestMovies->isEmpty())
            <div class="cw-panel p-5 text-center" data-scroll-fade>
                <i class="bi bi-film display-4 text-warning mb-3 d-block"></i>
                <h2 class="h4 fw-bold text-white">Kho phim đang được cập nhật</h2>
                <p class="text-secondary mb-3">Hiện chưa có phim nào trong hệ thống. Vui lòng quay lại sau!</p>
            </div>
        @else
            @if($latestMovies->isNotEmpty())
                <section class="mb-5">
                    <div class="cw-section-header" data-scroll-fade>
                        <h2 class="cw-section-title">Phim mới cập nhật</h2>
                        <a href="{{ route('movies.index') }}" class="btn btn-cw-outline btn-sm">
                            Xem tất cả <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="cw-scroll-track" data-drag-scroll>
                        @foreach($latestMovies as $movie)
                            <div class="cw-scroll-item" data-scroll-fade>
                                <x-movie-card :movie="$movie" />
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            @foreach($categoriesWithMovies as $category)
                <section class="mb-5">
                    <div class="cw-section-header" data-scroll-fade>
                        <h2 class="cw-section-title">{{ $category->name }}</h2>
                        <a href="{{ route('categories.show', $category->slug) }}" class="btn btn-cw-outline btn-sm">
                            Xem tất cả <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="cw-scroll-track" data-drag-scroll>
                        @foreach($category->movies as $movie)
                            <div class="cw-scroll-item" data-scroll-fade>
                                <x-movie-card :movie="$movie" />
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        @endif
    </div>
@endsection
