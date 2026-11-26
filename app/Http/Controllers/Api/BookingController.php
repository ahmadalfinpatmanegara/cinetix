<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Seat;
use App\Models\Showtime;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Riwayat pemesanan tiket berhasil diambil.',
            'data' => $bookings,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'showtime_id' => 'required|exists:showtimes,id',
            'seat_id' => 'required|exists:seats,id',
        ]);

        $showtime = Showtime::findOrFail($request->showtime_id);
        $seat = Seat::findOrFail($request->seat_id);

        if ($seat->studio_id !== $showtime->studio_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kursi tidak sesuai dengan studio pada jadwal tayang ini.',
                'data' => null,
            ], 422);
        }

        $alreadyBooked = Booking::where('showtime_id', $showtime->id)
            ->where('seat_id', $seat->id)
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($alreadyBooked) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kursi sudah dipesan oleh pengguna lain.',
                'data' => null,
            ], 409);
        }

        $booking = Booking::create([
            'booking_code' => 'CNX-' . strtoupper(Str::random(6)),
            'user_id' => $request->user()->id,
            'showtime_id' => $showtime->id,
            'seat_id' => $seat->id,
            'total_price' => $showtime->price,
            'status' => 'paid',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Pemesanan tiket berhasil dibuat.',
            'data' => $booking,
        ], 201);
    }
}