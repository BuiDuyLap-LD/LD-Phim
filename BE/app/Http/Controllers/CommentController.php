<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Movie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Movie $movie): RedirectResponse
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'min:2', 'max:1000'],
        ], [
            'content.required' => 'Vui lòng nhập nội dung bình luận.',
            'content.min' => 'Bình luận phải có ít nhất 2 ký tự.',
            'content.max' => 'Bình luận không được vượt quá 1000 ký tự.',
        ]);

        Comment::create([
            'user_id' => Auth::id(),
            'movie_id' => $movie->id,
            'content' => $validated['content'],
        ]);

        return back()->with('success', 'Đã đăng bình luận của bạn.');
    }

    public function update(Request $request, Comment $comment): RedirectResponse
    {
        if ($comment->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền sửa bình luận của người khác.');
        }

        $validated = $request->validate([
            'content' => ['required', 'string', 'min:2', 'max:1000'],
        ], [
            'content.required' => 'Nội dung bình luận không được để trống.',
            'content.min' => 'Bình luận phải có ít nhất 2 ký tự.',
            'content.max' => 'Bình luận không được vượt quá 1000 ký tự.',
        ]);

        $comment->update(['content' => $validated['content']]);

        return back()->with('success', 'Đã cập nhật bình luận.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        if ($comment->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xóa bình luận của người khác.');
        }

        $comment->delete();

        return back()->with('success', 'Đã xóa bình luận.');
    }
}
