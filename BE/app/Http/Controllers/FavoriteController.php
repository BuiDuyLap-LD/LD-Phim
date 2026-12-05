<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function index(): View
    {
        $favorites = Auth::user()
            ->favorites()
            ->with('categories')
            ->orderByPivot('created_at', 'desc')
            ->paginate(12);

        return view('favorites', compact('favorites'));
    }

    public function store(Movie $movie): RedirectResponse
    {
        Auth::user()->favorites()->syncWithoutDetaching([
            $movie->id => ['created_at' => now()],
        ]);

        return back()->with('success', 'Đã thêm "' . $movie->title . '" vào danh sách yêu thích.');
    }

    public function destroy(Movie $movie): RedirectResponse
    {
        Auth::user()->favorites()->detach($movie->id);

        return back()->with('success', 'Đã bỏ "' . $movie->title . '" khỏi danh sách yêu thích.');
    }
}
