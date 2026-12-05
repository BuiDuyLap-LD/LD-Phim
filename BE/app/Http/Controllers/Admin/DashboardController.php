<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Contact;
use App\Models\Movie;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'movies' => Movie::count(),
            'categories' => Category::count(),
            'users' => User::count(),
            'views' => (int) Movie::sum('views'),
            'comments' => Comment::count(),
            'unread_contacts' => Contact::where('is_read', false)->count(),
        ];

        $recentMovies = Movie::with('categories')->latest()->take(5)->get();
        $recentContacts = Contact::latest('created_at')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentMovies', 'recentContacts'));
    }
}
