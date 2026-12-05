@extends('layouts.app')

@section('title', 'Đăng nhập — LD-Phim')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="cw-panel p-4 p-lg-5" data-reveal>
                    <div class="text-center mb-4">
                        <span class="cw-brand-mark mb-3"><i class="bi bi-play-fill"></i></span>
                        <h1 class="h3 fw-bold text-white mb-1">Đăng nhập LD-Phim</h1>
                        <p class="text-secondary small mb-0">Đăng nhập để xem phim, bình luận và lưu phim yêu thích.</p>
                    </div>

                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="loginEmail" class="form-label small text-secondary">Email</label>
                            <input id="loginEmail" type="email" name="email" value="{{ old('email') }}" class="form-control cw-input @error('email') is-invalid @enderror" placeholder="email@LD-Phim.vn" required autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="loginPassword" class="form-label small text-secondary">Mật khẩu</label>
                            <div class="input-group">
                                <input id="loginPassword" type="password" name="password" class="form-control cw-input @error('password') is-invalid @enderror" placeholder="••••••••" required>
                                <button type="button" class="btn btn-cw-outline" onclick="togglePassword('loginPassword', this)" aria-label="Hiện hoặc ẩn mật khẩu">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="rememberCheck">
                            <label class="form-check-label small text-secondary" for="rememberCheck">
                                Ghi nhớ đăng nhập
                            </label>
                        </div>

                        <button type="submit" class="btn btn-cw-primary w-100 py-2 mb-3" data-magnetic>
                            Đăng nhập
                        </button>
                    </form>

                    <div class="text-center small text-secondary">
                        Chưa có tài khoản?
                        <a href="{{ route('register') }}" class="text-warning text-decoration-none fw-semibold">Đăng ký ngay</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>
@endpush
