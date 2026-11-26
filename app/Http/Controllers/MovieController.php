<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::latest()->paginate(10);
        return view('admin.movies.index', compact('movies'));
    }

    public function create()
    {
        return view('admin.movies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'synopsis' => 'required|string',
            'genre' => 'required|string|max:100',
            'duration_minutes' => 'required|integer|min:1',
            'release_date' => 'required|date',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $slug = Str::slug($validated['title']);
        if (Movie::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::random(5);
        }

        $posterPath = null;
        if ($request->hasFile('poster')) {
            $posterPath = $request->file('poster')->store('posters', 'public');
        }

        Movie::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'synopsis' => $validated['synopsis'],
            'genre' => $validated['genre'],
            'duration_minutes' => $validated['duration_minutes'],
            'release_date' => $validated['release_date'],
            'poster_path' => $posterPath,
        ]);

        return redirect()->route('admin.movies.index')
            ->with('success', 'Film berhasil ditambahkan.');
    }

    public function show(Movie $movie)
    {
        $movie->load('showtimes.studio');
        return view('admin.movies.show', compact('movie'));
    }

    public function edit(Movie $movie)
    {
        return view('admin.movies.edit', compact('movie'));
    }

    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'synopsis' => 'required|string',
            'genre' => 'required|string|max:100',
            'duration_minutes' => 'required|integer|min:1',
            'release_date' => 'required|date',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $slug = $movie->slug;
        if ($validated['title'] !== $movie->title) {
            $slug = Str::slug($validated['title']);
            if (Movie::where('slug', $slug)->where('id', '!=', $movie->id)->exists()) {
                $slug .= '-' . Str::random(5);
            }
        }

        $posterPath = $movie->poster_path;
        if ($request->hasFile('poster')) {
            if ($movie->poster_path && Storage::disk('public')->exists($movie->poster_path)) {
                Storage::disk('public')->delete($movie->poster_path);
            }
            $posterPath = $request->file('poster')->store('posters', 'public');
        }

        $movie->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'synopsis' => $validated['synopsis'],
            'genre' => $validated['genre'],
            'duration_minutes' => $validated['duration_minutes'],
            'release_date' => $validated['release_date'],
            'poster_path' => $posterPath,
        ]);

        return redirect()->route('admin.movies.index')
            ->with('success', 'Data film berhasil diperbarui.');
    }

    public function destroy(Movie $movie)
    {
        if ($movie->poster_path && Storage::disk('public')->exists($movie->poster_path)) {
            Storage::disk('public')->delete($movie->poster_path);
        }

        $movie->delete();

        return redirect()->route('admin.movies.index')
            ->with('success', 'Film berhasil dihapus.');
    }
}
