<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WatchController extends Controller
{
    public function show(string $slug, Request $request): View
    {
        $movie = Movie::with(['categories', 'episodes', 'comments.user'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Business rule 7: Each time the watch page is opened, increment views by 1
        $movie->increment('views');

        $currentEpisode = null;
        $videoSource = $movie->video_url;

        if ($movie->episodes->isNotEmpty()) {
            $epNumber = (int) $request->query('ep', $movie->episodes->first()->episode_number);
            $currentEpisode = $movie->episodes->firstWhere('episode_number', $epNumber)
                ?? $movie->episodes->first();
            if ($currentEpisode) {
                $videoSource = $currentEpisode->video_url;
            }
        }

        $isFavorited = Auth::user()->favorites()->where('movie_id', $movie->id)->exists();

        return view('watch', compact('movie', 'currentEpisode', 'videoSource', 'isFavorited'));
    }
}
