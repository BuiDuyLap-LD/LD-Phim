@extends('layouts.app')

@section('title', 'Thông tin cá nhân — LD-Phim')

@section('content')
    <div class="container py-4 py-lg-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="h2 fw-bold text-white mb-4" data-reveal>Thông tin cá nhân</h1>

                <div class="cw-panel p-4 p-lg-5 mb-4" data-reveal>
                    <h2 class="h5 fw-bold text-white mb-3">Cập nhật họ tên</h2>
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="profileEmail" class="form-label small text-secondary">Email tài khoản</label>
                            <input id="profileEmail" type="email" value="{{ $user->email }}" class="form-control cw-input" disabled>
                            <div class="form-text text-secondary">Email dùng để đăng nhập và không thể thay đổi.</div>
                        </div>

                        <div class="mb-4">
                            <label for="profileName" class="form-label small text-secondary">Họ và tên</label>
                            <input id="profileName" type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control cw-input @error('name') is-invalid @enderror" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-cw-primary" data-magnetic>
                            <i class="bi bi-check2-circle me-1"></i>Lưu thông tin
                        </button>
                    </form>
                </div>

                <div class="cw-panel p-4 p-lg-5" data-reveal>
                    <h2 class="h5 fw-bold text-white mb-3">Đổi mật khẩu</h2>
                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="currentPassword" class="form-label small text-secondary">Mật khẩu hiện tại</label>
                            <input id="currentPassword" type="password" name="current_password" class="form-control cw-input @error('current_password') is-invalid @enderror" required>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="newPassword" class="form-label small text-secondary">Mật khẩu mới</label>
                            <input id="newPassword" type="password" name="password" class="form-control cw-input @error('password') is-invalid @enderror" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="confirmPassword" class="form-label small text-secondary">Xác nhận mật khẩu mới</label>
                            <input id="confirmPassword" type="password" name="password_confirmation" class="form-control cw-input" required>
                        </div>

                        <button type="submit" class="btn btn-cw-outline">
                            <i class="bi bi-shield-lock me-1"></i>Cập nhật mật khẩu
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
