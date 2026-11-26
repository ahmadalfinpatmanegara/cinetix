<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'user_id',
        'showtime_id',
        'seat_id',
        'total_price',
        'status',
    ];

    // Relasi: Pesanan tiket ini dibuat oleh satu user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Pesanan tiket ini untuk satu jadwal tayang
    public function showtime(): BelongsTo
    {
        return $this->belongsTo(Showtime::class);
    }

    // Relasi: Pesanan tiket ini memesan satu kursi spesifik
    public function seat(): BelongsTo
    {
        return $this->belongsTo(Seat::class);
    }
}