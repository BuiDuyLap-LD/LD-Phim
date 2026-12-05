@extends('layouts.app')

@section('title', 'Đăng ký tài khoản — LD-Phim')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="cw-panel p-4 p-lg-5" data-reveal>
                    <div class="text-center mb-4">
                        <span class="cw-brand-mark mb-3"><i class="bi bi-person-plus-fill"></i></span>
                        <h1 class="h3 fw-bold text-white mb-1">Tạo tài khoản mới</h1>
                        <p class="text-secondary small mb-0">Mỗi địa chỉ email chỉ được đăng ký một tài khoản duy nhất.</p>
                    </div>

                    <form action="{{ route('register') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="regName" class="form-label small text-secondary">Họ và tên</label>
                            <input id="regName" type="text" name="name" value="{{ old('name') }}" class="form-control cw-input @error('name') is-invalid @enderror" placeholder="Nguyễn Văn A" required autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="regEmail" class="form-label small text-secondary">Email</label>
                            <input id="regEmail" type="email" name="email" value="{{ old('email') }}" class="form-control cw-input @error('email') is-invalid @enderror" placeholder="email@example.com" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="regPassword" class="form-label small text-secondary">Mật khẩu (tối thiểu 6 ký tự)</label>
                            <input id="regPassword" type="password" name="password" class="form-control cw-input @error('password') is-invalid @enderror" placeholder="••••••••" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="regPasswordConfirm" class="form-label small text-secondary">Xác nhận mật khẩu</label>
                            <input id="regPasswordConfirm" type="password" name="password_confirmation" class="form-control cw-input" placeholder="••••••••" required>
                        </div>

                        <button type="submit" class="btn btn-cw-primary w-100 py-2 mb-3" data-magnetic>
                            Đăng ký tài khoản
                        </button>
                    </form>

                    <div class="text-center small text-secondary">
                        Đã có tài khoản?
                        <a href="{{ route('login') }}" class="text-warning text-decoration-none fw-semibold">Đăng nhập</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
