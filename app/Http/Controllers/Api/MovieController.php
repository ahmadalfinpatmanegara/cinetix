<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MovieResource;
use App\Models\Movie;
use App\Models\Showtime;
use App\Models\Studio;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        $query = Movie::query();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('genre')) {
            $query->where('genre', 'like', '%' . $request->genre . '%');
        }

        $movies = $query->latest()->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Daftar film berhasil diambil.',
            'data' => MovieResource::collection($movies),
        ]);
    }

    public function show($id)
    {
        $movie = Movie::find($id);

        if (! $movie) {
            return response()->json([
                'status' => 'error',
                'message' => 'Film tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Detail film dan jadwal tayang berhasil diambil.',
            'data' => new MovieResource($movie),
        ]);
    }

    public function externalFeed()
    {
        return response()->json([
            'status' => 'success',
            'source' => 'Indonesia Cinema Box Office Dummy API (2026)',
            'message' => 'Data katalog film Indonesia dan Internasional 2026 berhasil dimuat.',
            'data' => $this->getIndonesia2026Movies(),
        ]);
    }

    public function syncFromExternal()
    {
        $externalMovies = $this->getIndonesia2026Movies();
        $studios = Studio::all();
        $importedCount = 0;

        foreach ($externalMovies as $index => $item) {
            $slug = Str::slug($item['title']);

            $movie = Movie::firstOrCreate(
                ['slug' => $slug],
                [
                    'title' => $item['title'],
                    'synopsis' => $item['synopsis'],
                    'genre' => $item['genre'],
                    'duration_minutes' => $item['duration_minutes'],
                    'poster_path' => $item['poster_path'],
                    'release_date' => $item['release_date'],
                ]
            );

            if ($movie->wasRecentlyCreated) {
                $importedCount++;

                if ($studios->isNotEmpty()) {
                    $studio = $studios[$index % $studios->count()];
                    $times = ['13:00:00', '16:15:00', '19:30:00'];

                    foreach ($times as $time) {
                        Showtime::create([
                            'movie_id' => $movie->id,
                            'studio_id' => $studio->id,
                            'show_date' => now()->addDay()->toDateString(),
                            'start_time' => $time,
                            'price' => 50000,
                        ]);
                    }
                }
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => "Sinkronisasi selesai. {$importedCount} film baru tahun 2026 berhasil ditambahkan beserta jadwal tayangnya.",
            'data' => MovieResource::collection(Movie::latest()->get()),
        ]);
    }

    private function getIndonesia2026Movies(): array
    {
        return [
            [
                'title' => 'Danur: The Last Chapter',
                'genre' => 'Horor, Misteri',
                'duration_minutes' => 112,
                'release_date' => '2026-03-18',
                'poster_path' => 'images/posters/Danur-The-Last-Chapter.jpg',
                'synopsis' => '<p>Babak penutup kisah Risa Saraswati menghadapi teror paling kelam yang mengancam ikatan persahabatannya dengan Peter cs di masa dewasa.</p>',
            ],
            [
                'title' => 'Avengers: Doomsday',
                'genre' => 'Action, Sci-Fi',
                'duration_minutes' => 158,
                'release_date' => '2026-05-01',
                'poster_path' => 'images/posters/Avengers-Doomsday.jpg',
                'synopsis' => '<p>Para pahlawan terkuat bumi harus bersatu kembali menghadapi ancaman multiverse baru yang dipimpin oleh Victor Von Doom.</p>',
            ],
            [
                'title' => 'Janur Ireng',
                'genre' => 'Horor, Thriller',
                'duration_minutes' => 118,
                'release_date' => '2026-04-09',
                'poster_path' => 'images/posters/Janur-Ireng.jpg',
                'synopsis' => '<p>Prekuel kelam semesta Sewu Dino yang mengungkap asal-usul santet paling mematikan di tanah Jawa dan perseteruan trah Kuncoro.</p>',
            ],
            [
                'title' => 'The Mandalorian and Grogu',
                'genre' => 'Sci-Fi, Adventure',
                'duration_minutes' => 134,
                'release_date' => '2026-05-22',
                'poster_path' => 'images/posters/The-Mandalorian-and-Grogu.jpg',
                'synopsis' => '<p>Din Djarin dan Grogu menjalankan misi berbahaya di wilayah Outer Rim demi menjaga perdamaian galaksi setelah runtuhnya Kekaisaran.</p>',
            ],
            [
                'title' => 'Toy Story 5',
                'genre' => 'Animation, Family',
                'duration_minutes' => 104,
                'release_date' => '2026-06-19',
                'poster_path' => 'images/posters/Toy-Story-5.jpg',
                'synopsis' => '<p>Woody, Buzz Lightyear, dan kawan-kawan menghadapi tantangan zaman modern ketika perhatian anak-anak beralih ke perangkat elektronik.</p>',
            ],
            [
                'title' => 'Laut Bercerita',
                'genre' => 'Drama, Sejarah',
                'duration_minutes' => 130,
                'release_date' => '2026-08-13',
                'poster_path' => 'images/posters/Laut-Bercerita.jpg',
                'synopsis' => '<p>Adaptasi novel populer tentang perjuangan mahasiswa aktivis tahun 1998 dan penantian panjang keluarga yang kehilangan orang tercinta.</p>',
            ],
            [
                'title' => 'The Odyssey',
                'genre' => 'Action, Epic, Drama',
                'duration_minutes' => 165,
                'release_date' => '2026-07-17',
                'poster_path' => 'images/posters/The-Odyssey.jpg',
                'synopsis' => '<p>Perjalanan epik Raja Odysseus melintasi lautan penuh bahaya selama bertahun-tahun untuk pulang ke Ithaca setelah Perang Troya.</p>',
            ],
            [
                'title' => 'Spider-Man: Brand New Day',
                'genre' => 'Action, Adventure',
                'duration_minutes' => 142,
                'release_date' => '2026-07-31',
                'poster_path' => 'images/posters/Spider-Man-Brand-New-Day.jpg',
                'synopsis' => '<p>Peter Parker memulai babak hidup baru di New York tanpa seorang pun mengingat identitas aslinya sambil menghadapi ancaman kriminal baru.</p>',
            ],
        ];
    }
}