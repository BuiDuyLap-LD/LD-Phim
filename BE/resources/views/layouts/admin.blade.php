<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản trị — LD-Phim')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Be Vietnam Pro', system-ui, sans-serif;
            background-color: #0b101b;
            color: #e2e8f0;
        }
        .cw-admin-sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: #080c14;
            border-right: 1px solid rgba(148, 163, 184, 0.14);
        }
        .cw-admin-link {
            color: #94a3b8;
            border-radius: 10px;
            padding: 0.62rem 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .cw-admin-link:hover,
        .cw-admin-link.active {
            background-color: rgba(245, 158, 11, 0.14);
            color: #fbbf24;
        }
        .cw-admin-card {
            background-color: #111827;
            border: 1px solid rgba(148, 163, 184, 0.14);
            border-radius: 14px;
        }
        .table-dark-custom {
            --bs-table-bg: transparent;
            --bs-table-color: #e2e8f0;
            --bs-table-border-color: rgba(148, 163, 184, 0.12);
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Desktop Sidebar -->
        <aside class="cw-admin-sidebar d-none d-lg-flex flex-column p-3 flex-shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-white fw-bold fs-5 mb-4 px-2">
                <span class="badge bg-warning text-dark rounded-3 p-2"><i class="bi bi-film"></i></span>
                <span>LD-Phim Admin</span>
            </a>

            <nav class="nav flex-column gap-1 flex-grow-1">
                <a href="{{ route('admin.dashboard') }}" class="cw-admin-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Tổng quan
                </a>
                <a href="{{ route('admin.movies.index') }}" class="cw-admin-link {{ request()->routeIs('admin.movies.*') ? 'active' : '' }}">
                    <i class="bi bi-camera-reels"></i> Quản lý phim
                </a>
                <a href="{{ route('admin.categories.index') }}" class="cw-admin-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i> Quản lý thể loại
                </a>
                <a href="{{ route('admin.users.index') }}" class="cw-admin-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Quản lý người dùng
                </a>
                <a href="{{ route('admin.comments.index') }}" class="cw-admin-link {{ request()->routeIs('admin.comments.*') ? 'active' : '' }}">
                    <i class="bi bi-chat-left-text"></i> Quản lý bình luận
                </a>
                <a href="{{ route('admin.contacts.index') }}" class="cw-admin-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                    <i class="bi bi-envelope"></i> Quản lý liên hệ
                </a>
            </nav>

            <div class="pt-3 border-top border-secondary border-opacity-25">
                <a href="{{ route('home') }}" class="cw-admin-link mb-2">
                    <i class="bi bi-box-arrow-up-right"></i> Xem trang người dùng
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="cw-admin-link w-100 border-0 bg-transparent text-danger">
                        <i class="bi bi-box-arrow-right"></i> Đăng xuất
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-grow-1 min-w-0 d-flex flex-column min-vh-100">
            <header class="border-bottom border-secondary border-opacity-25 px-3 px-lg-4 py-3 d-flex align-items-center justify-content-between bg-dark bg-opacity-50">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMobileMenu" aria-label="Mở menu quản trị">
                        <i class="bi bi-list"></i>
                    </button>
                    <div>
                        <h1 class="h5 mb-0 fw-bold text-white">@yield('page_title', 'Bảng điều khiển')</h1>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3 small">
                    <span class="text-secondary d-none sm-inline">{{ Auth::user()->name }}</span>
                    <span class="badge bg-warning text-dark">Admin</span>
                </div>
            </header>

            <main class="p-3 p-lg-4 flex-grow-1">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="adminMobileMenu">
        <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
            <h5 class="offcanvas-title fw-bold">LD-Phim Admin</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Đóng"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column gap-1">
            <a href="{{ route('admin.dashboard') }}" class="cw-admin-link">Tổng quan</a>
            <a href="{{ route('admin.movies.index') }}" class="cw-admin-link">Quản lý phim</a>
            <a href="{{ route('admin.categories.index') }}" class="cw-admin-link">Quản lý thể loại</a>
            <a href="{{ route('admin.users.index') }}" class="cw-admin-link">Quản lý người dùng</a>
            <a href="{{ route('admin.comments.index') }}" class="cw-admin-link">Quản lý bình luận</a>
            <a href="{{ route('admin.contacts.index') }}" class="cw-admin-link">Quản lý liên hệ</a>
            <hr class="border-secondary opacity-25">
            <a href="{{ route('home') }}" class="cw-admin-link">Về trang chủ</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
