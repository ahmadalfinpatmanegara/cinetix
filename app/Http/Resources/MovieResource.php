<?php

namespace App\Http\Resources;

use App\Models\Showtime;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MovieResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $showtimes = Showtime::where('movie_id', $this->id)
            ->orderBy('show_date')
            ->orderBy('start_time')
            ->get();

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'synopsis' => strip_tags($this->synopsis),
            'genre' => $this->genre,
            'duration_minutes' => (int) $this->duration_minutes,
            'poster_path' => $this->poster_path,
            'release_date' => $this->release_date,
            'showtimes' => ShowtimeResource::collection($showtimes),
        ];
    }
}