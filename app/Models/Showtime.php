<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Showtime extends Model
{
    protected $fillable = [
        'movie_id',
        'studio_id',
        'show_date',
        'start_time',
        'price',
    ];

    // Relasi: Jadwal tayang ini milik satu film
    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    // Relasi: Jadwal tayang ini berada di satu studio
    public function studio(): BelongsTo
    {
        return $this->belongsTo(Studio::class);
    }

    // Relasi: Satu jadwal tayang bisa memiliki banyak pesanan tiket
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}