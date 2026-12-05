<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LD-Phim — Xem phim trực tuyến')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/cinewave.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="cw-body">
    <!-- LD-Phim 3s Intro Splash Screen -->
    <div id="ld-splash-screen" class="ld-splash" role="dialog" aria-label="Chào mừng đến với LD-Phim">
        <div class="ld-splash-logo-wrap">
            <img src="{{ asset('images/ld-phim-logo.svg') }}" alt="LD-Phim — Không gian điện ảnh" class="ld-splash-logo">
            <div class="ld-splash-bar" aria-hidden="true">
                <div class="ld-splash-bar-fill"></div>
            </div>
        </div>
    </div>
    <script>
        if (sessionStorage.getItem('ld_phim_intro_shown')) {
            document.getElementById('ld-splash-screen')?.remove();
        }
    </script>

    <div class="cw-scroll-progress" aria-hidden="true"></div>
    <div id="cw-cursor-glow" class="cw-cursor-glow" aria-hidden="true"></div>

    <header class="sticky-top">
        <nav class="navbar navbar-expand-lg navbar-dark cw-navbar py-2">
            <div class="container">
                <a class="navbar-brand cw-brand" href="{{ route('home') }}">
                    <span class="cw-brand-mark"><i class="bi bi-play-fill"></i></span>
                    <span>LD-Phim</span>
                </a>

                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#cwMainNav" aria-controls="cwMainNav" aria-expanded="false" aria-label="Mở menu điều hướng">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse gap-3" id="cwMainNav">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link cw-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Trang chủ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link cw-nav-link {{ request()->routeIs('movies.index') ? 'active' : '' }}" href="{{ route('movies.index') }}">Phim</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link cw-nav-link dropdown-toggle {{ request()->routeIs('categories.show') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Thể loại
                            </a>
                            <ul class="dropdown-menu cw-dropdown-menu">
                                @forelse($navCategories ?? [] as $cat)
                                    <li>
                                        <a class="dropdown-item" href="{{ route('categories.show', $cat->slug) }}">{{ $cat->name }}</a>
                                    </li>
                                @empty
                                    <li><span class="dropdown-item text-secondary">Chưa có thể loại</span></li>
                                @endforelse
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link cw-nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Liên hệ</a>
                        </li>
                    </ul>

                    <form action="{{ route('movies.search') }}" method="GET" class="cw-search-box" role="search">
                        <label for="cwNavSearch" class="visually-hidden">Tìm kiếm phim theo tên</label>
                        <input id="cwNavSearch" type="search" name="q" value="{{ request('q') }}" class="form-control cw-search-input" placeholder="Tìm tên phim...">
                        <button type="submit" class="cw-search-btn" aria-label="Tìm kiếm">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>

                    <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                        @guest
                            <a href="{{ route('login') }}" class="btn btn-cw-outline btn-sm">Đăng nhập</a>
                            <a href="{{ route('register') }}" class="btn btn-cw-primary btn-sm" data-magnetic>Đăng ký</a>
                        @else
                            <div class="dropdown">
                                <button class="btn btn-cw-outline btn-sm dropdown-toggle d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-person-circle text-warning"></i>
                                    <span>{{ Auth::user()->name }}</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end cw-dropdown-menu">
                                    @if(Auth::user()->isAdmin())
                                        <li>
                                            <a class="dropdown-item text-warning fw-semibold" href="{{ route('admin.dashboard') }}">
                                                <i class="bi bi-speedometer2 me-2"></i>Khu vực quản trị
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider border-secondary opacity-25"></li>
                                    @endif
                                    <li>
                                        <a class="dropdown-item" href="{{ route('favorites.index') }}">
                                            <i class="bi bi-heart-fill text-danger me-2"></i>Phim yêu thích
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('profile') }}">
                                            <i class="bi bi-person-gear me-2"></i>Thông tin cá nhân
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider border-secondary opacity-25"></li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="bi bi-box-arrow-right me-2"></i>Đăng xuất
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @endguest
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="cw-main">
        @if(session('success') || session('error') || session('info'))
            <div class="container pt-3">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
                    </div>
                @endif
                @if(session('info'))
                    <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="bi bi-info-circle-fill me-2"></i>{{ session('info') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
                    </div>
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="cw-footer">
        <div class="container">
            <div class="row gy-4 pb-4 border-bottom border-secondary border-opacity-25">
                <!-- Cột Logo & Thông tin đồ án -->
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('home') }}" class="d-inline-block mb-3">
                        <img src="{{ asset('images/ld-phim-logo.svg') }}" alt="LD-Phim" style="height: 54px; width: auto;">
                    </a>
                    <p class="small text-secondary mb-3" style="max-width: 320px; line-height: 1.65;">
                        Nền tảng xem phim trực tuyến <strong class="text-light">LD-Phim</strong> phục vụ đồ án môn học. Video và trailer sử dụng nguồn phim mẫu hợp lệ cho mục đích nghiên cứu và trình bày học tập.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="cw-footer-badge"><i class="bi bi-mortarboard-fill text-warning me-1"></i>Đồ án môn học</span>
                        <span class="cw-footer-badge"><i class="bi bi-shield-check text-success me-1"></i>Laravel & MySQL</span>
                        <span class="cw-footer-badge"><i class="bi bi-film text-info me-1"></i>HD Demo</span>
                    </div>
                </div>

                <!-- Cột Giới thiệu -->
                <div class="col-6 col-lg-2 col-md-6">
                    <h3 class="cw-footer-heading">Giới thiệu</h3>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small">
                        <li><a href="{{ route('home') }}" class="cw-footer-link">Trang chủ LD-Phim</a></li>
                        <li><a href="{{ route('movies.index') }}" class="cw-footer-link">Kho phim trực tuyến</a></li>
                        <li><a href="{{ route('movies.index', ['sort' => 'views']) }}" class="cw-footer-link">Phim xem nhiều nhất</a></li>
                        <li><a href="{{ route('movies.index', ['sort' => 'year']) }}" class="cw-footer-link">Phim mới phát hành</a></li>
                    </ul>
                </div>

                <!-- Cột Thể loại -->
                <div class="col-6 col-lg-2 col-md-4">
                    <h3 class="cw-footer-heading">Thể loại</h3>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small">
                        @forelse(($navCategories ?? collect())->take(5) as $cat)
                            <li><a href="{{ route('categories.show', $cat->slug) }}" class="cw-footer-link">{{ $cat->name }}</a></li>
                        @empty
                            <li><a href="{{ route('movies.index') }}" class="cw-footer-link">Tất cả thể loại</a></li>
                        @endforelse
                    </ul>
                </div>

                <!-- Cột Quy định & Tài khoản -->
                <div class="col-6 col-lg-2 col-md-4">
                    <h3 class="cw-footer-heading">Tài khoản & Quy định</h3>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small">
                        @guest
                            <li><a href="{{ route('login') }}" class="cw-footer-link">Đăng nhập thành viên</a></li>
                            <li><a href="{{ route('register') }}" class="cw-footer-link">Đăng ký tài khoản</a></li>
                        @else
                            <li><a href="{{ route('favorites.index') }}" class="cw-footer-link">Phim yêu thích</a></li>
                            <li><a href="{{ route('profile') }}" class="cw-footer-link">Thông tin cá nhân</a></li>
                        @endguest
                        <li><a href="{{ route('contact') }}" class="cw-footer-link">Quy định nội dung mẫu</a></li>
                        <li><a href="{{ route('contact') }}" class="cw-footer-link">Bảo mật tài khoản</a></li>
                    </ul>
                </div>

                <!-- Cột Thông tin & Hỗ trợ -->
                <div class="col-6 col-lg-2 col-md-4">
                    <h3 class="cw-footer-heading">Thông tin</h3>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small">
                        <li><a href="{{ route('contact') }}" class="cw-footer-link">Liên hệ quản trị</a></li>
                        <li><a href="{{ route('contact') }}" class="cw-footer-link">Góp ý & Báo lỗi</a></li>
                        <li class="text-secondary pt-1"><i class="bi bi-envelope me-1 text-warning"></i>lienhe@ldphim.edu.vn</li>
                        <li class="text-secondary"><i class="bi bi-geo-alt me-1 text-warning"></i>TP. Hồ Chí Minh, Việt Nam</li>
                    </ul>
                </div>
            </div>

            <div class="pt-3 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small text-secondary">
                <div>&copy; {{ date('Y') }} <strong class="text-light">LD-Phim</strong>. Dự án Website xem phim trực tuyến.</div>
                <div>Thiết kế Cinema Dark Editorial · Hỗ trợ đầy đủ máy tính & điện thoại</div>
            </div>
        </div>
    </footer>

    <!-- Floating 2s Hover Mini Preview Card (18s limit) -->
    <div id="ld-hover-preview" class="ld-hover-preview" aria-hidden="true">
        <div class="ld-preview-media">
            <video id="ld-preview-video" muted playsinline preload="metadata"></video>
            <img id="ld-preview-fallback" src="" alt="" class="d-none">
            <div class="ld-preview-title-overlay" id="ld-preview-title"></div>
            <span class="ld-preview-timer-badge" id="ld-preview-timer">18s</span>
            <button type="button" class="ld-preview-close-btn" id="ld-preview-close" aria-label="Đóng xem nhanh">
                <i class="bi bi-x-lg"></i>
            </button>
            <button type="button" class="ld-preview-mute-btn" id="ld-preview-mute" aria-label="Bật hoặc tắt tiếng">
                <i class="bi bi-volume-mute-fill"></i>
            </button>
            <div class="ld-preview-ended d-none" id="ld-preview-ended">
                <i class="bi bi-lock-fill text-warning fs-4 mb-1"></i>
                <div class="fw-bold text-white small mb-2">Hết thời gian xem trước (18s)</div>
                <a href="#" id="ld-preview-ended-watch" class="btn btn-cw-primary btn-sm px-3">
                    <i class="bi bi-play-fill me-1"></i>Click để xem phim
                </a>
            </div>
        </div>
        <div class="ld-preview-body">
            <div class="d-flex align-items-center gap-2 mb-2">
                <a href="#" id="ld-preview-watch-btn" class="btn btn-cw-primary btn-sm flex-grow-1">
                    <i class="bi bi-play-fill me-1"></i>Xem ngay
                </a>
                @auth
                    <form id="ld-preview-fav-form" action="" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-cw-outline btn-sm" title="Thêm vào yêu thích">
                            <i class="bi bi-heart"></i> Yêu thích
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-cw-outline btn-sm" title="Đăng nhập để lưu yêu thích">
                        <i class="bi bi-heart"></i> Yêu thích
                    </a>
                @endauth
                <a href="#" id="ld-preview-detail-btn" class="btn btn-cw-outline btn-sm" title="Chi tiết phim">
                    <i class="bi bi-info-circle"></i>
                </a>
            </div>
            <div class="small text-secondary text-truncate" id="ld-preview-meta"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/cinewave-gestures.js') }}"></script>
    @stack('scripts')
</body>
</html>
