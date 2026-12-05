@extends('layouts.admin')

@section('title', 'Tổng quan quản trị — LD-Phim')
@section('page_title', 'Tổng quan hệ thống')

@section('content')
    <div class="row g-3 g-lg-4 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="cw-admin-card p-3 h-100">
                <div class="small text-secondary mb-1">Tổng số phim</div>
                <div class="h3 fw-bold text-white mb-0">{{ number_format($stats['movies']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="cw-admin-card p-3 h-100">
                <div class="small text-secondary mb-1">Thể loại</div>
                <div class="h3 fw-bold text-white mb-0">{{ number_format($stats['categories']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="cw-admin-card p-3 h-100">
                <div class="small text-secondary mb-1">Người dùng</div>
                <div class="h3 fw-bold text-white mb-0">{{ number_format($stats['users']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="cw-admin-card p-3 h-100">
                <div class="small text-secondary mb-1">Tổng lượt xem</div>
                <div class="h3 fw-bold text-warning mb-0">{{ number_format($stats['views']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="cw-admin-card p-3 h-100">
                <div class="small text-secondary mb-1">Bình luận</div>
                <div class="h3 fw-bold text-white mb-0">{{ number_format($stats['comments']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="cw-admin-card p-3 h-100">
                <div class="small text-secondary mb-1">Liên hệ chưa đọc</div>
                <div class="h3 fw-bold text-danger mb-0">{{ number_format($stats['unread_contacts']) }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="cw-admin-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold text-white mb-0">Phim mới thêm gần đây</h2>
                    <a href="{{ route('admin.movies.create') }}" class="btn btn-warning btn-sm fw-semibold">
                        <i class="bi bi-plus-lg me-1"></i>Thêm phim
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-dark-custom align-middle mb-0 small">
                        <thead>
                            <tr class="text-secondary">
                                <th>Tên phim</th>
                                <th>Năm</th>
                                <th>Lượt xem</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentMovies as $movie)
                                <tr>
                                    <td class="fw-semibold text-white">{{ $movie->title }}</td>
                                    <td>{{ $movie->release_year ?? '—' }}</td>
                                    <td>{{ number_format($movie->views) }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.movies.edit', $movie) }}" class="btn btn-outline-warning btn-sm py-0 px-2">Sửa</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-3">Chưa có phim nào.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="cw-admin-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold text-white mb-0">Liên hệ mới nhất</h2>
                    <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-secondary btn-sm">Xem tất cả</a>
                </div>
                @forelse($recentContacts as $contact)
                    <div class="p-3 rounded-3 mb-2" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(148,163,184,0.12);">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="text-white small">{{ $contact->name }}</strong>
                            @if($contact->is_read)
                                <span class="badge bg-secondary">Đã đọc</span>
                            @else
                                <span class="badge bg-warning text-dark">Chưa đọc</span>
                            @endif
                        </div>
                        <div class="small text-secondary text-truncate">{{ $contact->subject ?: $contact->message }}</div>
                    </div>
                @empty
                    <p class="text-secondary small mb-0">Chưa có liên hệ nào.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
