<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Studio extends Model
{
    protected $fillable = [
        'name',
        'total_rows',
        'seats_per_row',
    ];

    // Relasi: Satu studio punya banyak kursi
    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }

    // Relasi: Satu studio bisa dipakai untuk banyak jadwal tayang
    public function showtimes(): HasMany
    {
        return $this->hasMany(Showtime::class);
    }
}