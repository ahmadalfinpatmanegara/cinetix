<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Showtime;
use App\Models\Studio;
use Illuminate\Http\Request;

class ShowtimeController extends Controller
{
    public function index()
    {
        $showtimes = Showtime::with(['movie', 'studio'])
            ->orderBy('show_date', 'desc')
            ->orderBy('start_time', 'asc')
            ->paginate(10);

        return view('admin.showtimes.index', compact('showtimes'));
    }

    public function create()
    {
        $movies = Movie::orderBy('title')->get();
        $studios = Studio::orderBy('name')->get();
        return view('admin.showtimes.create', compact('movies', 'studios'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'studio_id' => 'required|exists:studios,id',
            'show_date' => 'required|date',
            'start_time' => 'required',
            'price' => 'required|integer|min:0',
        ]);

        Showtime::create($validated);

        return redirect()->route('admin.showtimes.index')
            ->with('success', 'Jadwal tayang berhasil ditambahkan.');
    }

    public function show(Showtime $showtime)
    {
        $showtime->load(['movie', 'studio']);
        return view('admin.showtimes.show', compact('showtime'));
    }

    public function edit(Showtime $showtime)
    {
        $movies = Movie::orderBy('title')->get();
        $studios = Studio::orderBy('name')->get();
        return view('admin.showtimes.edit', compact('showtime', 'movies', 'studios'));
    }

    public function update(Request $request, Showtime $showtime)
    {
        $validated = $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'studio_id' => 'required|exists:studios,id',
            'show_date' => 'required|date',
            'start_time' => 'required',
            'price' => 'required|integer|min:0',
        ]);

        $showtime->update($validated);

        return redirect()->route('admin.showtimes.index')
            ->with('success', 'Jadwal tayang berhasil diperbarui.');
    }

    public function destroy(Showtime $showtime)
    {
        $showtime->delete();

        return redirect()->route('admin.showtimes.index')
            ->with('success', 'Jadwal tayang berhasil dihapus.');
    }
}
