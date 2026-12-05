@extends('layouts.app')

@section('title', $pageTitle . ' — LD-Phim')

@section('content')
    <div class="container py-4 py-lg-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4" data-reveal>
            <div>
                <h1 class="h2 fw-bold text-white mb-1">{{ $pageTitle }}</h1>
                <p class="text-secondary mb-0">{{ $pageSubtitle }}</p>
            </div>

            @if($searchQuery !== null)
                <a href="{{ route('movies.index') }}" class="btn btn-cw-outline btn-sm">
                    <i class="bi bi-x-circle me-1"></i>Xóa từ khóa tìm kiếm
                </a>
            @endif
        </div>

        <!-- Category Chips & Sort Bar -->
        <div class="cw-panel p-3 mb-4" data-reveal>
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('movies.index') }}" class="cw-chip {{ !$activeCategory && $searchQuery === null ? 'active' : '' }}">
                        Tất cả
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('categories.show', $cat->slug) }}" class="cw-chip {{ $activeCategory && $activeCategory->id === $cat->id ? 'active' : '' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>

                @if($searchQuery === null)
                    <form method="GET" class="d-flex flex-wrap gap-2 align-items-center">
                        @if($years->isNotEmpty() && !$activeCategory)
                            <select name="year" class="form-select form-select-sm cw-input w-auto" onchange="this.form.submit()" aria-label="Lọc theo năm">
                                <option value="">Mọi năm</option>
                                @foreach($years as $y)
                                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>Năm {{ $y }}</option>
                                @endforeach
                            </select>
                        @endif
                        <select name="sort" class="form-select form-select-sm cw-input w-auto" onchange="this.form.submit()" aria-label="Sắp xếp">
                            <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Mới nhất</option>
                            <option value="year" {{ request('sort') === 'year' ? 'selected' : '' }}>Năm phát hành</option>
                            <option value="views" {{ request('sort') === 'views' ? 'selected' : '' }}>Xem nhiều nhất</option>
                        </select>
                    </form>
                @endif
            </div>
        </div>

        @if($movies->isEmpty())
            <div class="cw-panel p-5 text-center" data-reveal>
                <i class="bi bi-search display-4 text-secondary mb-3 d-block"></i>
                <h2 class="h4 fw-bold text-white">Không tìm thấy phim phù hợp</h2>
                <p class="text-secondary mb-4">
                    @if($searchQuery !== null)
                        Không có phim nào khớp với từ khóa "<strong>{{ $searchQuery }}</strong>".
                    @else
                        Hiện chưa có phim nào trong danh mục này.
                    @endif
                </p>
                <a href="{{ route('movies.index') }}" class="btn btn-cw-primary" data-magnetic>
                    Xem tất cả phim
                </a>
            </div>
        @else
            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-4 g-3 g-md-4">
                @foreach($movies as $movie)
                    <div class="col">
                        <x-movie-card :movie="$movie" />
                    </div>
                @endforeach
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $movies->links() }}
            </div>
        @endif
    </div>
@endsection
