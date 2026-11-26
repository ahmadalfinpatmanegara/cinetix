<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Movie extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'synopsis',
        'genre',
        'duration_minutes',
        'poster_path',
        'release_date',
    ];

    // Relasi: Satu film bisa punya banyak jadwal tayang
    public function showtimes(): HasMany
    {
        return $this->hasMany(Showtime::class);
    }
}