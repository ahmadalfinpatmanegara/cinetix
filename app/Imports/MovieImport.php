<?php

namespace App\Imports;

use App\Models\Movie;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class MovieImport implements ToModel, WithHeadingRow
{
    public function model(array $row): ?Model
    {
        if (empty($row['title'])) {
            return null;
        }

        $releaseDate = now()->toDateString();
        if (!empty($row['release_date'])) {
            if (is_numeric($row['release_date'])) {
                $releaseDate = Date::excelToDateTimeObject($row['release_date'])->format('Y-m-d');
            } else {
                try {
                    $releaseDate = date('Y-m-d', strtotime($row['release_date']));
                } catch (\Exception $e) {
                    $releaseDate = now()->toDateString();
                }
            }
        }

        $posterPath = !empty($row['poster_path']) ? trim($row['poster_path']) : null;

        return Movie::updateOrCreate(
            ['slug' => Str::slug($row['title'])],
            [
                'title'            => $row['title'],
                'synopsis'         => $row['synopsis'] ?? '-',
                'genre'            => $row['genre'] ?? 'Drama',
                'duration_minutes' => $row['duration_minutes'] ?? 120,
                'poster_path'      => $posterPath,
                'release_date'     => $releaseDate,
            ]
        );
    }
}
