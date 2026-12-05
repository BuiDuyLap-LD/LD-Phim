@extends('layouts.admin')

@section('title', 'Quản lý bình luận — LD-Phim')
@section('page_title', 'Quản lý bình luận')

@section('content')
    <div class="cw-admin-card p-4">
        @if($comments->isEmpty())
            <p class="text-secondary text-center py-4 mb-0">Chưa có bình luận nào.</p>
        @else
            <div class="table-responsive">
                <table class="table table-dark-custom align-middle">
                    <thead>
                        <tr class="text-secondary small">
                            <th>Người bình luận</th>
                            <th>Phim</th>
                            <th>Nội dung</th>
                            <th>Thời gian</th>
                            <th class="text-end">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($comments as $comment)
                            <tr>
                                <td class="fw-semibold text-white">{{ $comment->user->name ?? 'N/A' }}</td>
                                <td>
                                    @if($comment->movie)
                                        <a href="{{ route('movies.show', $comment->movie->slug) }}" target="_blank" class="text-warning text-decoration-none">
                                            {{ $comment->movie->title }}
                                        </a>
                                    @else
                                        <span class="text-secondary">Phim đã xóa</span>
                                    @endif
                                </td>
                                <td class="small">{{ $comment->content }}</td>
                                <td class="small text-secondary">{{ $comment->created_at?->format('d/m/Y H:i') }}</td>
                                <td class="text-end">
                                    <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Xóa bình luận này?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $comments->links() }}
            </div>
        @endif
    </div>
@endsection
