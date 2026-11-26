<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Seat extends Model
{
    protected $fillable = [
        'studio_id',
        'seat_code',
    ];

    // Relasi: Kursi ini berada di satu studio
    public function studio(): BelongsTo
    {
        return $this->belongsTo(Studio::class);
    }

    // Relasi: Kursi ini bisa dipesan berkali-kali di jadwal tayang yang berbeda
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}