@extends('layouts.app')

@section('title', 'Phim yêu thích — LD-Phim')

@section('content')
    <div class="container py-4 py-lg-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4" data-reveal>
            <div>
                <h1 class="h2 fw-bold text-white mb-1">
                    <i class="bi bi-heart-fill text-danger me-2"></i>Phim yêu thích
                </h1>
                <p class="text-secondary mb-0">Danh sách những bộ phim bạn đã lưu lại ({{ $favorites->total() }} phim).</p>
            </div>
            <a href="{{ route('movies.index') }}" class="btn btn-cw-outline btn-sm">Khám phá thêm phim</a>
        </div>

        @if($favorites->isEmpty())
            <div class="cw-panel p-5 text-center" data-reveal>
                <i class="bi bi-heart display-4 text-secondary mb-3 d-block"></i>
                <h2 class="h4 fw-bold text-white">Danh sách yêu thích đang trống</h2>
                <p class="text-secondary mb-4">Hãy bấm nút Yêu thích ở trang chi tiết phim để lưu lại những bộ phim bạn muốn xem.</p>
                <a href="{{ route('movies.index') }}" class="btn btn-cw-primary" data-magnetic>Khám phá phim ngay</a>
            </div>
        @else
            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-4 g-3 g-md-4">
                @foreach($favorites as $movie)
                    <div class="col d-flex flex-column gap-2">
                        <x-movie-card :movie="$movie" />
                        <form action="{{ route('favorites.destroy', $movie) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100 rounded-3">
                                <i class="bi bi-trash me-1"></i>Bỏ yêu thích
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $favorites->links() }}
            </div>
        @endif
    </div>
@endsection
