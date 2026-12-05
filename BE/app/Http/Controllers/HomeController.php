<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Movie;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredMovies = Movie::with('categories')
            ->where('is_featured', true)
            ->latest()
            ->take(5)
            ->get();

        $heroMovie = $featuredMovies->first() ?? Movie::with('categories')->latest()->first();

        $latestMovies = Movie::with('categories')
            ->latest()
            ->take(10)
            ->get();

        $categoriesWithMovies = Category::with(['movies' => function ($query) {
            $query->with('categories')->latest()->take(6);
        }])->get()->filter(fn (Category $cat) => $cat->movies->isNotEmpty())->take(4);

        $waterfallMovies = Movie::with(['categories', 'episodes'])
            ->latest()
            ->take(24)
            ->get();

        return view('home', compact('heroMovie', 'featuredMovies', 'latestMovies', 'categoriesWithMovies', 'waterfallMovies'));
    }
}
