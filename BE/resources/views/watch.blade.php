@extends('layouts.app')

@section('title', 'Xem phim: ' . $movie->title . ' — LD-Phim')

@section('content')
    <div class="container py-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <a href="{{ route('movies.show', $movie->slug) }}" class="btn btn-cw-outline btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Quay lại chi tiết phim
            </a>
            <div class="small text-secondary">
                <i class="bi bi-eye me-1 text-warning"></i>{{ number_format($movie->views) }} lượt xem
            </div>
        </div>

        <h1 class="h3 fw-bold text-white mb-3">
            {{ $movie->title }}
            @if($currentEpisode)
                <span class="text-warning fs-5">— {{ $currentEpisode->title ?: 'Tập ' . $currentEpisode->episode_number }}</span>
            @endif
        </h1>

        <div class="cw-player-stage mb-4">
            @if($videoSource)
                @if(\App\Models\Movie::isEmbedVideo($videoSource))
                    <div class="ratio ratio-16x9">
                        <iframe src="{{ \App\Models\Movie::toEmbedUrl($videoSource) }}" title="{{ $movie->title }}" allowfullscreen></iframe>
                    </div>
                @else
                    <video class="w-100 d-block" style="max-height: 74vh; background: #000;" src="{{ \App\Models\Movie::resolveMediaUrl($videoSource) }}" controls autoplay playsinline poster="{{ $movie->posterUrl() }}">
                        Trình duyệt của bạn không hỗ trợ phát video HTML5.
                    </video>
                @endif
            @else
                <div class="p-5 text-center">
                    <i class="bi bi-camera-video-off display-3 text-warning mb-3 d-block"></i>
                    <h2 class="h4 fw-bold text-white">Phim hiện chưa có video</h2>
                    <p class="text-secondary mb-4">Nguồn video cho phim này đang được cập nhật. Bạn có thể xem trailer hoặc quay lại trang chi tiết.</p>
                    <a href="{{ route('movies.show', $movie->slug) }}" class="btn btn-cw-primary">Quay lại chi tiết phim</a>
                </div>
            @endif
        </div>

        @if($movie->episodes->isNotEmpty())
            <div class="cw-panel p-4 mb-4">
                <h2 class="h6 text-uppercase text-secondary fw-bold mb-3">Danh sách tập phim</h2>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($movie->episodes as $ep)
                        <a href="{{ route('watch', ['slug' => $movie->slug, 'ep' => $ep->episode_number]) }}"
                           class="btn btn-sm {{ $currentEpisode && $currentEpisode->id === $ep->id ? 'btn-cw-primary' : 'btn-cw-outline' }}">
                            Tập {{ $ep->episode_number }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="cw-panel p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        @foreach($movie->categories as $cat)
                            <a href="{{ route('categories.show', $cat->slug) }}" class="cw-chip">{{ $cat->name }}</a>
                        @endforeach
                    </div>
                    @if($movie->description)
                        <p class="text-secondary mb-0 small">{{ $movie->description }}</p>
                    @endif
                </div>
                <div>
                    @if($isFavorited)
                        <form action="{{ route('favorites.destroy', $movie) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="bi bi-heart-fill me-1"></i>Đã yêu thích
                            </button>
                        </form>
                    @else
                        <form action="{{ route('favorites.store', $movie) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-cw-outline btn-sm">
                                <i class="bi bi-heart me-1"></i>Yêu thích
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
