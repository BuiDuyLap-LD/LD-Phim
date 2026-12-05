@extends('layouts.app')

@section('title', $movie->title . ' — LD-Phim')

@section('content')
    <div class="container py-4 py-lg-5">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-secondary text-decoration-none">Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="{{ route('movies.index') }}" class="text-secondary text-decoration-none">Phim</a></li>
                <li class="breadcrumb-item active text-warning" aria-current="page">{{ $movie->title }}</li>
            </ol>
        </nav>

        <div class="cw-panel p-4 p-lg-5 mb-5" data-reveal>
            <div class="row gy-4 align-items-start">
                <div class="col-md-4 col-lg-3">
                    <div class="cw-movie-card-wrap">
                        <div class="cw-movie-card" data-tilt-card>
                            <div class="cw-movie-poster">
                                <img src="{{ $movie->posterUrl() }}" alt="Poster {{ $movie->title }}">
                                <div class="cw-card-sheen" aria-hidden="true"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-8 col-lg-9">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        @if($movie->is_featured)
                            <span class="badge bg-warning text-dark fw-bold"><i class="bi bi-star-fill me-1"></i>Phim nổi bật</span>
                        @endif
                        @foreach($movie->categories as $cat)
                            <a href="{{ route('categories.show', $cat->slug) }}" class="cw-chip">{{ $cat->name }}</a>
                        @endforeach
                    </div>

                    <h1 class="display-6 fw-bold text-white mb-3">{{ $movie->title }}</h1>

                    <div class="row g-2 small text-secondary mb-4">
                        @if($movie->release_year)
                            <div class="col-sm-6 col-lg-4">
                                <i class="bi bi-calendar3 text-warning me-2"></i>Năm phát hành: <strong class="text-light">{{ $movie->release_year }}</strong>
                            </div>
                        @endif
                        @if($movie->duration)
                            <div class="col-sm-6 col-lg-4">
                                <i class="bi bi-clock text-warning me-2"></i>Thời lượng: <strong class="text-light">{{ $movie->duration }} phút</strong>
                            </div>
                        @endif
                        <div class="col-sm-6 col-lg-4">
                            <i class="bi bi-eye text-warning me-2"></i>Lượt xem: <strong class="text-light">{{ number_format($movie->views) }}</strong>
                        </div>
                        @if($movie->director)
                            <div class="col-12 mt-2">
                                <i class="bi bi-camera-video text-warning me-2"></i>Đạo diễn: <strong class="text-light">{{ $movie->director }}</strong>
                            </div>
                        @endif
                        @if($movie->actors)
                            <div class="col-12">
                                <i class="bi bi-people text-warning me-2"></i>Diễn viên: <span class="text-light">{{ $movie->actors }}</span>
                            </div>
                        @endif
                    </div>

                    @if($movie->description)
                        <div class="mb-4">
                            <h2 class="h6 text-uppercase text-secondary fw-bold mb-2">Nội dung phim</h2>
                            <p class="text-light opacity-75 mb-0" style="line-height: 1.7;">{{ $movie->description }}</p>
                        </div>
                    @endif

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        @auth
                            <a href="{{ route('watch', $movie->slug) }}" class="btn btn-cw-primary px-4 py-2" data-magnetic>
                                <i class="bi bi-play-fill me-1"></i>Xem phim
                            </a>

                            @if($isFavorited)
                                <form action="{{ route('favorites.destroy', $movie) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger px-3 py-2 rounded-3">
                                        <i class="bi bi-heart-fill me-1"></i>Đã yêu thích
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('favorites.store', $movie) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-cw-outline px-3 py-2">
                                        <i class="bi bi-heart me-1"></i>Thêm vào yêu thích
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-cw-primary px-4 py-2" data-magnetic>
                                <i class="bi bi-box-arrow-in-right me-1"></i>Đăng nhập để xem phim
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-cw-outline px-3 py-2">
                                <i class="bi bi-heart me-1"></i>Yêu thích (cần đăng nhập)
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        @if($movie->trailerEmbedUrl())
            <section class="mb-5" data-reveal>
                <h2 class="cw-section-title mb-3">Trailer giới thiệu</h2>
                <div class="cw-player-stage ratio ratio-16x9">
                    <iframe src="{{ $movie->trailerEmbedUrl() }}" title="Trailer {{ $movie->title }}" allowfullscreen loading="lazy"></iframe>
                </div>
            </section>
        @endif

        <!-- Comments Section -->
        <section class="cw-panel p-4 p-lg-5 mb-5" data-reveal>
            <h2 class="cw-section-title mb-4">Bình luận ({{ $movie->comments->count() }})</h2>

            @auth
                <form action="{{ route('comments.store', $movie) }}" method="POST" class="mb-4">
                    @csrf
                    <div class="mb-3">
                        <label for="commentContent" class="form-label small text-secondary">Viết bình luận của bạn</label>
                        <textarea id="commentContent" name="content" rows="3" class="form-control cw-input @error('content') is-invalid @enderror" placeholder="Chia sẻ cảm nhận của bạn về bộ phim...">{{ old('content') }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-cw-primary btn-sm px-4" data-magnetic>
                        <i class="bi bi-send me-1"></i>Gửi bình luận
                    </button>
                </form>
            @else
                <div class="alert alert-dark border border-secondary border-opacity-25 d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                    <span>Vui lòng đăng nhập để tham gia bình luận về bộ phim này.</span>
                    <a href="{{ route('login') }}" class="btn btn-cw-primary btn-sm">Đăng nhập ngay</a>
                </div>
            @endauth

            @if($movie->comments->isEmpty())
                <p class="text-secondary mb-0">Chưa có bình luận nào. Hãy là người đầu tiên chia sẻ cảm nhận!</p>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach($movie->comments as $comment)
                        <div class="p-3 rounded-3" style="background: rgba(255,255,255,0.03); border: 1px solid var(--cw-border);">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <div>
                                    <strong class="text-white">{{ $comment->user->name ?? 'Thành viên' }}</strong>
                                    <span class="text-secondary small ms-2">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>

                                @if(Auth::id() === $comment->user_id)
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-sm btn-outline-warning py-0 px-2" data-bs-toggle="collapse" data-bs-target="#editComment{{ $comment->id }}">
                                            Sửa
                                        </button>
                                        <form action="{{ route('comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Bạn chắc chắn muốn xóa bình luận này?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">Xóa</button>
                                        </form>
                                    </div>
                                @endif
                            </div>

                            <p class="mb-0 text-light opacity-75">{{ $comment->content }}</p>

                            @if(Auth::id() === $comment->user_id)
                                <div class="collapse mt-3" id="editComment{{ $comment->id }}">
                                    <form action="{{ route('comments.update', $comment) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="input-group">
                                            <input type="text" name="content" value="{{ $comment->content }}" class="form-control cw-input form-control-sm" required>
                                            <button type="submit" class="btn btn-cw-primary btn-sm">Lưu</button>
                                        </div>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        @if($relatedMovies->isNotEmpty())
            <section>
                <div class="cw-section-header" data-reveal>
                    <h2 class="cw-section-title">Phim cùng thể loại</h2>
                </div>
                <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-3 g-md-4">
                    @foreach($relatedMovies as $rel)
                        <div class="col">
                            <x-movie-card :movie="$rel" />
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
