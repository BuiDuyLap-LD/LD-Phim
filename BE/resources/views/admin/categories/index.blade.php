@extends('layouts.admin')

@section('title', 'Quản lý thể loại — LD-Phim')
@section('page_title', 'Quản lý thể loại')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="cw-admin-card p-4">
                <h2 class="h6 fw-bold text-white mb-3">Thêm thể loại mới</h2>
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="catName" class="form-label small text-secondary">Tên thể loại <span class="text-danger">*</span></label>
                        <input id="catName" type="text" name="name" value="{{ old('name') }}" class="form-control bg-dark text-white border-secondary @error('name') is-invalid @enderror" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="catSlug" class="form-label small text-secondary">Slug (để trống tự tạo)</label>
                        <input id="catSlug" type="text" name="slug" value="{{ old('slug') }}" class="form-control bg-dark text-white border-secondary @error('slug') is-invalid @enderror">
                        @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-warning fw-bold w-100">Thêm thể loại</button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="cw-admin-card p-4">
                <h2 class="h6 fw-bold text-white mb-3">Danh sách thể loại ({{ $categories->count() }})</h2>
                <div class="table-responsive">
                    <table class="table table-dark-custom align-middle mb-0">
                        <thead>
                            <tr class="text-secondary small">
                                <th>Tên thể loại</th>
                                <th>Slug</th>
                                <th>Số phim</th>
                                <th class="text-end">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $cat)
                                <tr>
                                    <td class="fw-semibold text-white">{{ $cat->name }}</td>
                                    <td class="text-secondary small">{{ $cat->slug }}</td>
                                    <td><span class="badge bg-secondary">{{ $cat->movies_count }}</span></td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editCat{{ $cat->id }}">Sửa</button>
                                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa thể loại này? Các phim thuộc thể loại vẫn được giữ lại.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Xóa</button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Edit Modal -->
                                <div class="modal fade" id="editCat{{ $cat->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="{{ route('admin.categories.update', $cat) }}" method="POST" class="modal-content bg-dark text-white border-secondary">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header border-secondary">
                                                <h5 class="modal-title">Sửa thể loại</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label small text-secondary">Tên thể loại</label>
                                                    <input type="text" name="name" value="{{ $cat->name }}" class="form-control bg-dark text-white border-secondary" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-secondary">Slug</label>
                                                    <input type="text" name="slug" value="{{ $cat->slug }}" class="form-control bg-dark text-white border-secondary">
                                                </div>
                                            </div>
                                            <div class="modal-footer border-secondary">
                                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                                                <button type="submit" class="btn btn-warning fw-bold">Lưu thay đổi</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">Chưa có thể loại nào.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
