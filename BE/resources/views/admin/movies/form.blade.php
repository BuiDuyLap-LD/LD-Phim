@extends('layouts.admin')

@php $isEdit = $movie->exists; @endphp
@section('title', ($isEdit ? 'Sửa phim' : 'Thêm phim mới') . ' — LD-Phim')
@section('page_title', $isEdit ? 'Sửa phim: ' . $movie->title : 'Thêm phim mới')

@section('content')
    <div class="cw-admin-card p-4">
        <form action="{{ $isEdit ? route('admin.movies.update', $movie) : route('admin.movies.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="title" class="form-label small text-secondary">Tên phim <span class="text-danger">*</span></label>
                            <input id="title" type="text" name="title" value="{{ old('title', $movie->title) }}" class="form-control bg-dark text-white border-secondary @error('title') is-invalid @enderror" required>
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="slug" class="form-label small text-secondary">Slug (để trống tự tạo)</label>
                            <input id="slug" type="text" name="slug" value="{{ old('slug', $movie->slug) }}" class="form-control bg-dark text-white border-secondary @error('slug') is-invalid @enderror">
                            @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="release_year" class="form-label small text-secondary">Năm phát hành</label>
                            <input id="release_year" type="number" name="release_year" value="{{ old('release_year', $movie->release_year) }}" class="form-control bg-dark text-white border-secondary @error('release_year') is-invalid @enderror" min="1900" max="2100">
                            @error('release_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="duration" class="form-label small text-secondary">Thời lượng (phút)</label>
                            <input id="duration" type="number" name="duration" value="{{ old('duration', $movie->duration) }}" class="form-control bg-dark text-white border-secondary @error('duration') is-invalid @enderror" min="1">
                            @error('duration') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="director" class="form-label small text-secondary">Đạo diễn</label>
                            <input id="director" type="text" name="director" value="{{ old('director', $movie->director) }}" class="form-control bg-dark text-white border-secondary">
                        </div>

                        <div class="col-12">
                            <label for="actors" class="form-label small text-secondary">Diễn viên</label>
                            <input id="actors" type="text" name="actors" value="{{ old('actors', $movie->actors) }}" class="form-control bg-dark text-white border-secondary" placeholder="Ví dụ: Diễn viên A, Diễn viên B...">
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label small text-secondary">Mô tả tóm tắt</label>
                            <textarea id="description" name="description" rows="4" class="form-control bg-dark text-white border-secondary">{{ old('description', $movie->description) }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label for="trailer_url" class="form-label small text-secondary">Liên kết Trailer (YouTube URL)</label>
                            <input id="trailer_url" type="text" name="trailer_url" value="{{ old('trailer_url', $movie->trailer_url) }}" class="form-control bg-dark text-white border-secondary" placeholder="https://www.youtube.com/watch?v=...">
                        </div>

                        <div class="col-md-6">
                            <label for="video_url" class="form-label small text-secondary">Liên kết Video phim (.mp4 hoặc YouTube)</label>
                            <input id="video_url" type="text" name="video_url" value="{{ old('video_url', $movie->video_url) }}" class="form-control bg-dark text-white border-secondary" placeholder="https://.../video.mp4">
                        </div>

                        <div class="col-12">
                            <label class="form-label small text-secondary d-block">Thể loại</label>
                            <div class="p-3 rounded border border-secondary bg-dark">
                                @php $oldCats = old('categories', $selectedCategories); @endphp
                                @if($categories->isNotEmpty())
                                    <div class="d-flex flex-wrap gap-3 mb-3">
                                        @foreach($categories as $cat)
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="categories[]" value="{{ $cat->id }}" id="cat{{ $cat->id }}" {{ in_array($cat->id, $oldCats) ? 'checked' : '' }}>
                                                <label class="form-check-label small" for="cat{{ $cat->id }}">{{ $cat->name }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="small text-secondary mb-2">
                                        Chưa có thể loại nào trong danh sách. Bạn có thể nhập nhanh ở ô bên dưới hoặc <a href="{{ route('admin.categories.index') }}" class="text-warning text-decoration-none">quản lý thể loại tại đây</a>.
                                    </p>
                                @endif

                                <label for="new_categories" class="form-label small text-secondary mb-1">Nhập thể loại mới (tùy chọn, cách nhau bởi dấu phẩy)</label>
                                <input id="new_categories" type="text" name="new_categories" value="{{ old('new_categories') }}" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Ví dụ: Hành động, Viễn tưởng, Hoạt hình">
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeatured" {{ old('is_featured', $movie->is_featured) ? 'checked' : '' }}>
                                <label class="form-check-label text-warning fw-semibold" for="isFeatured">Đánh dấu là Phim nổi bật (hiển thị trên Hero trang chủ)</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <label for="poster" class="form-label small text-secondary">Ảnh Poster (JPG, PNG, WEBP, SVG · tối đa 2MB)</label>
                    <input id="poster" type="file" name="poster" accept="image/*" class="form-control bg-dark text-white border-secondary mb-3 @error('poster') is-invalid @enderror" onchange="previewPoster(event)">
                    @error('poster') <div class="invalid-feedback d-block mb-2">{{ $message }}</div> @enderror

                    <div class="border border-secondary rounded-3 overflow-hidden bg-dark text-center" style="aspect-ratio: 2/3; max-width: 260px;">
                        <img id="posterPreview" src="{{ $isEdit ? $movie->posterUrl() : asset('images/poster-placeholder.svg') }}" alt="Xem trước poster" class="w-100 h-100 object-fit-cover">
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top border-secondary border-opacity-25 d-flex gap-2">
                <button type="submit" class="btn btn-warning fw-bold px-4">
                    <i class="bi bi-save me-1"></i>{{ $isEdit ? 'Lưu thay đổi' : 'Thêm phim' }}
                </button>
                <a href="{{ route('admin.movies.index') }}" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
function previewPoster(event) {
    const file = event.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function (e) {
        document.getElementById('posterPreview').src = e.target.result;
    };
    reader.readAsDataURL(file);
}
</script>
@endpush
