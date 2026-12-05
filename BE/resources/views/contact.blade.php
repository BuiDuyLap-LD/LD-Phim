@extends('layouts.app')

@section('title', 'Liên hệ — LD-Phim')

@section('content')
    <div class="container py-4 py-lg-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="mb-4" data-reveal>
                    <h1 class="h2 fw-bold text-white mb-2">Liên hệ & Góp ý</h1>
                    <p class="text-secondary mb-0">
                        Mọi góp ý về nội dung, báo lỗi video hoặc yêu cầu hỗ trợ sẽ được gửi trực tiếp tới đội ngũ quản trị LD-Phim để tiếp nhận và xử lý.
                    </p>
                </div>

                <div class="cw-panel p-4 p-lg-5" data-reveal>
                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="contactName" class="form-label small text-secondary">Họ và tên <span class="text-danger">*</span></label>
                                <input id="contactName" type="text" name="name" value="{{ old('name', Auth::user()->name ?? '') }}" class="form-control cw-input @error('name') is-invalid @enderror" placeholder="Nguyễn Văn A" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="contactEmail" class="form-label small text-secondary">Email liên hệ <span class="text-danger">*</span></label>
                                <input id="contactEmail" type="email" name="email" value="{{ old('email', Auth::user()->email ?? '') }}" class="form-control cw-input @error('email') is-invalid @enderror" placeholder="email@example.com" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="contactSubject" class="form-label small text-secondary">Tiêu đề (tùy chọn)</label>
                                <input id="contactSubject" type="text" name="subject" value="{{ old('subject') }}" class="form-control cw-input @error('subject') is-invalid @enderror" placeholder="Ví dụ: Góp ý giao diện, đề xuất phim...">
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="contactMessage" class="form-label small text-secondary">Nội dung <span class="text-danger">*</span></label>
                                <textarea id="contactMessage" name="message" rows="5" class="form-control cw-input @error('message') is-invalid @enderror" placeholder="Nhập nội dung bạn muốn gửi..." required>{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 pt-2">
                                <button type="submit" class="btn btn-cw-primary px-4" data-magnetic>
                                    <i class="bi bi-send me-2"></i>Gửi liên hệ
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
