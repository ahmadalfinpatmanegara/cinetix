<?php

namespace App\Exports;

use App\Models\Movie;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;

class MovieTemplateExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection(): Collection
    {
        $movies = Movie::all();

        if ($movies->isEmpty()) {
            return collect([
                [
                    'title' => 'Contoh Judul Film',
                    'synopsis' => 'Sinopsis film ditulis di sini...',
                    'genre' => 'Action',
                    'duration_minutes' => 120,
                    'poster_path' => '',
                    'release_date' => '2026-12-01'
                ]
            ]);
        }

        return $movies;
    }

    public function headings(): array
    {
        return [
            'title',
            'synopsis',
            'genre',
            'duration_minutes',
            'poster_path',
            'release_date'
        ];
    }

    public function map($movie): array
    {
        return [
            is_array($movie) ? $movie['title'] : $movie->title,
            is_array($movie) ? $movie['synopsis'] : $movie->synopsis,
            is_array($movie) ? $movie['genre'] : $movie->genre,
            is_array($movie) ? $movie['duration_minutes'] : $movie->duration_minutes,
            is_array($movie) ? $movie['poster_path'] : $movie->poster_path,
            is_array($movie) ? $movie['release_date'] : $movie->release_date,
        ];
    }
}
