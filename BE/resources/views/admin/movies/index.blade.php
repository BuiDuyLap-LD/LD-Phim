@extends('layouts.admin')

@section('title', 'Quản lý phim — LD-Phim')
@section('page_title', 'Quản lý phim')

@section('content')
    <div class="cw-admin-card p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <form action="{{ route('admin.movies.index') }}" method="GET" class="d-flex gap-2">
                <input type="search" name="q" value="{{ $q }}" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Tìm theo tên phim...">
                <button type="submit" class="btn btn-outline-warning btn-sm">Tìm</button>
                @if($q !== '')
                    <a href="{{ route('admin.movies.index') }}" class="btn btn-outline-secondary btn-sm">Xóa</a>
                @endif
            </form>

            <a href="{{ route('admin.movies.create') }}" class="btn btn-warning btn-sm fw-bold">
                <i class="bi bi-plus-lg me-1"></i>Thêm phim mới
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-dark-custom align-middle">
                <thead>
                    <tr class="text-secondary small">
                        <th style="width: 68px;">Poster</th>
                        <th>Tên phim</th>
                        <th>Năm</th>
                        <th>Thể loại</th>
                        <th>Nổi bật</th>
                        <th>Lượt xem</th>
                        <th class="text-end">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movies as $movie)
                        <tr>
                            <td>
                                <img src="{{ $movie->posterUrl() }}" alt="{{ $movie->title }}" class="rounded" style="width: 48px; height: 68px; object-fit: cover;">
                            </td>
                            <td>
                                <div class="fw-semibold text-white">{{ $movie->title }}</div>
                                <div class="small text-secondary">{{ $movie->slug }}</div>
                            </td>
                            <td>{{ $movie->release_year ?? '—' }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($movie->categories as $cat)
                                        <span class="badge bg-secondary bg-opacity-50">{{ $cat->name }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                @if($movie->is_featured)
                                    <span class="badge bg-warning text-dark">Nổi bật</span>
                                @else
                                    <span class="text-secondary small">Thường</span>
                                @endif
                            </td>
                            <td>{{ number_format($movie->views) }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('movies.show', $movie->slug) }}" target="_blank" class="btn btn-outline-light btn-sm" title="Xem trên trang chủ">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.movies.edit', $movie) }}" class="btn btn-outline-warning btn-sm">Sửa</a>
                                    <form action="{{ route('admin.movies.destroy', $movie) }}" method="POST" onsubmit="return confirm('Xóa phim này sẽ xóa toàn bộ bình luận, yêu thích và tập phim liên quan. Bạn chắc chắn muốn xóa?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">Không có phim nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $movies->links() }}
        </div>
    </div>
@endsection
