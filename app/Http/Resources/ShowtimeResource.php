<?php

namespace App\Http\Resources;

use App\Models\Movie;
use App\Models\Studio;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShowtimeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $movie = Movie::find($this->movie_id);
        $studio = Studio::find($this->studio_id);

        return [
            'id' => $this->id,
            'show_date' => $this->show_date,
            'start_time' => $this->start_time,
            'price' => (int) $this->price,
            'movie' => $movie ? [
                'id' => $movie->id,
                'title' => $movie->title,
                'genre' => $movie->genre,
                'duration_minutes' => $movie->duration_minutes,
            ] : null,
            'studio' => $studio ? [
                'id' => $studio->id,
                'name' => $studio->name,
                'capacity' => $studio->total_rows * $studio->seats_per_row,
            ] : null,
        ];
    }
}