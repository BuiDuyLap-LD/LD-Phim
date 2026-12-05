@extends('layouts.admin')

@section('title', 'Quản lý liên hệ — LD-Phim')
@section('page_title', 'Quản lý liên hệ')

@section('content')
    <div class="cw-admin-card p-4">
        @if($contacts->isEmpty())
            <p class="text-secondary text-center py-4 mb-0">Chưa có liên hệ nào.</p>
        @else
            <div class="table-responsive">
                <table class="table table-dark-custom align-middle">
                    <thead>
                        <tr class="text-secondary small">
                            <th>Người gửi</th>
                            <th>Tiêu đề & Nội dung</th>
                            <th>Thời gian</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contacts as $contact)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-white">{{ $contact->name }}</div>
                                    <div class="small text-secondary">{{ $contact->email }}</div>
                                </td>
                                <td>
                                    @if($contact->subject)
                                        <div class="fw-semibold text-light small">{{ $contact->subject }}</div>
                                    @endif
                                    <div class="small text-secondary">{{ \Illuminate\Support\Str::limit($contact->message, 100) }}</div>
                                </td>
                                <td class="small text-secondary">{{ $contact->created_at?->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($contact->is_read)
                                        <span class="badge bg-secondary">Đã đọc</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Chưa đọc</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button" class="btn btn-outline-light btn-sm" data-bs-toggle="modal" data-bs-target="#viewContact{{ $contact->id }}">Xem</button>
                                        @if(!$contact->is_read)
                                            <form action="{{ route('admin.contacts.read', $contact) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-outline-success btn-sm">Đánh dấu đã đọc</button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Xóa liên hệ này?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Xóa</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <div class="modal fade" id="viewContact{{ $contact->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content bg-dark text-white border-secondary">
                                        <div class="modal-header border-secondary">
                                            <h5 class="modal-title">{{ $contact->subject ?: 'Nội dung liên hệ' }}</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="small text-secondary mb-2">Từ: <strong class="text-white">{{ $contact->name }}</strong> ({{ $contact->email }})</p>
                                            <p class="mb-0" style="white-space: pre-line;">{{ $contact->message }}</p>
                                        </div>
                                        <div class="modal-footer border-secondary">
                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Đóng</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $contacts->links() }}
            </div>
        @endif
    </div>
@endsection
