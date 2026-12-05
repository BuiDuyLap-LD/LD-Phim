<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MovieController extends Controller
{
    public function index(Request $request): View
    {
        $sort = $request->query('sort', 'latest');
        $year = $request->query('year');

        $query = Movie::with('categories');

        if ($year) {
            $query->where('release_year', (int) $year);
        }

        match ($sort) {
            'views' => $query->orderByDesc('views'),
            'year' => $query->orderByDesc('release_year'),
            default => $query->latest(),
        };

        $movies = $query->paginate(12)->withQueryString();
        $categories = Category::withCount('movies')->orderBy('name')->get();
        $years = Movie::whereNotNull('release_year')
            ->distinct()
            ->orderByDesc('release_year')
            ->pluck('release_year');

        return view('movies.index', [
            'movies' => $movies,
            'categories' => $categories,
            'years' => $years,
            'pageTitle' => 'Tất cả phim',
            'pageSubtitle' => 'Khám phá kho phim đa dạng thể loại, cập nhật liên tục.',
            'activeCategory' => null,
            'searchQuery' => null,
        ]);
    }

    public function byCategory(string $slug, Request $request): View
    {
        $category = Category::where('slug', $slug)->first();

        if (! $category) {
            $categories = Category::withCount('movies')->orderBy('name')->get();
            return view('movies.index', [
                'movies' => Movie::whereRaw('1 = 0')->paginate(12),
                'categories' => $categories,
                'years' => collect(),
                'pageTitle' => 'Không tìm thấy thể loại',
                'pageSubtitle' => 'Thể loại bạn chọn không tồn tại hoặc đã bị xóa.',
                'activeCategory' => null,
                'searchQuery' => null,
            ]);
        }

        $sort = $request->query('sort', 'latest');
        $query = $category->movies()->with('categories');

        match ($sort) {
            'views' => $query->orderByDesc('views'),
            'year' => $query->orderByDesc('release_year'),
            default => $query->latest(),
        };

        $movies = $query->paginate(12)->withQueryString();
        $categories = Category::withCount('movies')->orderBy('name')->get();
        $years = Movie::whereNotNull('release_year')->distinct()->orderByDesc('release_year')->pluck('release_year');

        return view('movies.index', [
            'movies' => $movies,
            'categories' => $categories,
            'years' => $years,
            'pageTitle' => 'Thể loại: ' . $category->name,
            'pageSubtitle' => 'Danh sách phim thuộc thể loại ' . $category->name . '.',
            'activeCategory' => $category,
            'searchQuery' => null,
        ]);
    }

    public function search(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $query = Movie::with('categories');

        if ($q !== '') {
            $query->where('title', 'like', '%' . $q . '%');
        } else {
            $query->whereRaw('1 = 0');
        }

        $movies = $query->latest()->paginate(12)->withQueryString();
        $categories = Category::withCount('movies')->orderBy('name')->get();
        $years = Movie::whereNotNull('release_year')->distinct()->orderByDesc('release_year')->pluck('release_year');

        return view('movies.index', [
            'movies' => $movies,
            'categories' => $categories,
            'years' => $years,
            'pageTitle' => $q !== '' ? 'Kết quả tìm kiếm: "' . $q . '"' : 'Tìm kiếm phim',
            'pageSubtitle' => $q !== '' ? 'Các phim có tên khớp với từ khóa của bạn.' : 'Nhập tên phim vào ô tìm kiếm để bắt đầu.',
            'activeCategory' => null,
            'searchQuery' => $q,
        ]);
    }

    public function show(string $slug): View
    {
        $movie = Movie::with(['categories', 'episodes', 'comments.user'])
            ->where('slug', $slug)
            ->firstOrFail();

        $isFavorited = false;
        if (Auth::check()) {
            $isFavorited = Auth::user()->favorites()->where('movie_id', $movie->id)->exists();
        }

        $relatedMovies = Movie::with('categories')
            ->where('id', '!=', $movie->id)
            ->whereHas('categories', function ($q) use ($movie) {
                $q->whereIn('categories.id', $movie->categories->pluck('id'));
            })
            ->latest()
            ->take(4)
            ->get();

        return view('movies.show', compact('movie', 'isFavorited', 'relatedMovies'));
    }
}
