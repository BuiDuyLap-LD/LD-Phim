<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::withCount(['comments', 'favorites'])->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function toggleActive(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Bạn không thể tự khóa tài khoản của chính mình.');
        }

        $user->update(['is_active' => ! $user->is_active]);
        $statusText = $user->is_active ? 'mở khóa' : 'khóa';

        return back()->with('success', 'Đã ' . $statusText . ' tài khoản "' . $user->email . '".');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Bạn không thể tự xóa tài khoản của chính mình.');
        }

        $email = $user->email;
        $user->delete();

        return back()->with('success', 'Đã xóa tài khoản "' . $email . '".');
    }
}
