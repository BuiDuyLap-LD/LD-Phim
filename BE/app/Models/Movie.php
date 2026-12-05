<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Movie extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'poster',
        'trailer_url',
        'video_url',
        'release_year',
        'duration',
        'director',
        'actors',
        'views',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'release_year' => 'integer',
            'duration' => 'integer',
            'views' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'movie_category');
    }

    public function episodes(): HasMany
    {
        return $this->hasMany(Episode::class)->orderBy('episode_number');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->latest();
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')
            ->withPivot('created_at');
    }

    public function posterUrl(): string
    {
        if (! $this->poster) {
            return asset('images/poster-placeholder.svg');
        }

        if (Str::startsWith($this->poster, ['http://', 'https://', '/'])) {
            return $this->poster;
        }

        return asset('storage/' . ltrim($this->poster, '/'));
    }

    public function trailerEmbedUrl(): ?string
    {
        return self::toEmbedUrl($this->trailer_url);
    }

    public static function toEmbedUrl(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        if (preg_match('~(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/embed/)([a-zA-Z0-9_-]{6,})~', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1] . '?rel=0';
        }

        return $url;
    }

    public static function isEmbedVideo(?string $url): bool
    {
        if (! $url) {
            return false;
        }

        return Str::contains($url, ['youtube.com', 'youtu.be', 'vimeo.com']);
    }

    public static function normalizeStoragePath(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $clean = trim($path, " \t\n\r\0\x0B\"'");
        if ($clean === '') {
            return null;
        }

        if (Str::startsWith($clean, ['http://', 'https://'])) {
            return $clean;
        }

        $clean = str_replace('\\', '/', $clean);
        if (preg_match('~storage/app/public/(.+)$~i', $clean, $m)) {
            $clean = $m[1];
        }

        return ltrim($clean, '/');
    }

    public static function resolveMediaUrl(?string $path): ?string
    {
        $clean = self::normalizeStoragePath($path);
        if (! $clean) {
            return null;
        }

        if (Str::startsWith($clean, ['http://', 'https://'])) {
            return $clean;
        }

        $encoded = collect(explode('/', $clean))
            ->map(fn ($seg) => rawurlencode($seg))
            ->implode('/');

        $ext = strtolower(pathinfo($clean, PATHINFO_EXTENSION));
        if (in_array($ext, ['mp4', 'webm', 'ogg', 'ogv', 'mov', 'mkv'], true)) {
            return url('/media/' . $encoded);
        }

        return asset('storage/' . $encoded);
    }
}
