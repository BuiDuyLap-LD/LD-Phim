<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Movie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MovieController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $query = Movie::with('categories')->latest();

        if ($q !== '') {
            $query->where('title', 'like', '%' . $q . '%');
        }

        $movies = $query->paginate(10)->withQueryString();

        return view('admin.movies.index', compact('movies', 'q'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.movies.form', [
            'movie' => new Movie(),
            'categories' => $categories,
            'selectedCategories' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMovie($request);

        $slug = $this->uniqueSlug($validated['slug'] ?? $validated['title']);

        $posterPath = null;
        if ($request->hasFile('poster')) {
            $posterPath = $request->file('poster')->store('movies/posters', 'public');
        }

        $movie = Movie::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'poster' => $posterPath,
            'trailer_url' => $validated['trailer_url'] ?? null,
            'video_url' => Movie::normalizeStoragePath($validated['video_url'] ?? null),
            'release_year' => $validated['release_year'] ?? null,
            'duration' => $validated['duration'] ?? null,
            'director' => $validated['director'] ?? null,
            'actors' => $validated['actors'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        $movie->categories()->sync($this->resolveCategoryIds($validated['categories'] ?? [], $validated['new_categories'] ?? null));

        return redirect()->route('admin.movies.index')
            ->with('success', 'Đã thêm phim "' . $movie->title . '" thành công.');
    }

    public function edit(Movie $movie): View
    {
        $categories = Category::orderBy('name')->get();
        $selectedCategories = $movie->categories()->pluck('categories.id')->all();

        return view('admin.movies.form', compact('movie', 'categories', 'selectedCategories'));
    }

    public function update(Request $request, Movie $movie): RedirectResponse
    {
        $validated = $this->validateMovie($request, $movie->id);

        $slug = $this->uniqueSlug($validated['slug'] ?? $validated['title'], $movie->id);

        $posterPath = $movie->poster;
        if ($request->hasFile('poster')) {
            if ($movie->poster && ! Str::startsWith($movie->poster, ['http://', 'https://'])) {
                Storage::disk('public')->delete($movie->poster);
            }
            $posterPath = $request->file('poster')->store('movies/posters', 'public');
        }

        $movie->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'poster' => $posterPath,
            'trailer_url' => $validated['trailer_url'] ?? null,
            'video_url' => Movie::normalizeStoragePath($validated['video_url'] ?? null),
            'release_year' => $validated['release_year'] ?? null,
            'duration' => $validated['duration'] ?? null,
            'director' => $validated['director'] ?? null,
            'actors' => $validated['actors'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        $movie->categories()->sync($this->resolveCategoryIds($validated['categories'] ?? [], $validated['new_categories'] ?? null));

        return redirect()->route('admin.movies.index')
            ->with('success', 'Đã cập nhật phim "' . $movie->title . '" thành công.');
    }

    public function destroy(Movie $movie): RedirectResponse
    {
        $title = $movie->title;

        if ($movie->poster && ! Str::startsWith($movie->poster, ['http://', 'https://'])) {
            Storage::disk('public')->delete($movie->poster);
        }

        $movie->delete();

        return redirect()->route('admin.movies.index')
            ->with('success', 'Đã xóa phim "' . $title . '" và toàn bộ bình luận, yêu thích, tập phim liên quan.');
    }

    private function validateMovie(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => [
                'nullable',
                'string',
                'max:220',
                Rule::unique('movies', 'slug')->ignore($ignoreId),
            ],
            'description' => ['nullable', 'string'],
            'poster' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'trailer_url' => ['nullable', 'string', 'max:500'],
            'video_url' => ['nullable', 'string', 'max:500'],
            'release_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'duration' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'director' => ['nullable', 'string', 'max:100'],
            'actors' => ['nullable', 'string'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer', 'exists:categories,id'],
            'new_categories' => ['nullable', 'string', 'max:255'],
        ], [
            'title.required' => 'Vui lòng nhập tên phim.',
            'title.max' => 'Tên phim tối đa 200 ký tự.',
            'slug.unique' => 'Đường dẫn (slug) này đã tồn tại.',
            'poster.mimes' => 'Poster phải có định dạng JPG, PNG, WEBP hoặc SVG.',
            'poster.max' => 'Kích thước poster tối đa 2MB.',
            'release_year.integer' => 'Năm phát hành phải là số nguyên.',
            'duration.integer' => 'Thời lượng phải là số phút hợp lệ.',
        ]);
    }

    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'phim';
        $slug = $base;
        $counter = 2;

        while (
            Movie::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function resolveCategoryIds(array $selectedIds, ?string $newCategoriesText): array
    {
        $ids = collect($selectedIds)->map(fn ($id) => (int) $id)->filter()->values()->all();

        if ($newCategoriesText) {
            $names = array_filter(array_map('trim', explode(',', $newCategoriesText)));
            foreach ($names as $name) {
                $existing = Category::where('name', $name)->first();
                if ($existing) {
                    $ids[] = $existing->id;
                    continue;
                }

                $baseSlug = Str::slug($name) ?: 'the-loai';
                $slug = $baseSlug;
                $counter = 2;
                while (Category::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $counter;
                    $counter++;
                }

                $created = Category::create(['name' => $name, 'slug' => $slug]);
                $ids[] = $created->id;
            }
        }

        return array_values(array_unique($ids));
    }
}
