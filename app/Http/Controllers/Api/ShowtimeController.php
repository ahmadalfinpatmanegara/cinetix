<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ShowtimeResource;
use App\Models\Booking;
use App\Models\Seat;
use App\Models\Showtime;

class ShowtimeController extends Controller
{
    public function index()
    {
        $showtimes = Showtime::orderBy('show_date')->orderBy('start_time')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Daftar jadwal tayang berhasil diambil.',
            'data' => ShowtimeResource::collection($showtimes),
        ]);
    }

    public function availableSeats($id)
    {
        $showtime = Showtime::find($id);

        if (! $showtime) {
            return response()->json([
                'status' => 'error',
                'message' => 'Jadwal tayang tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        $bookedSeatIds = Booking::where('showtime_id', $showtime->id)
            ->where('status', '!=', 'cancelled')
            ->pluck('seat_id')
            ->toArray();

        $seats = Seat::where('studio_id', $showtime->studio_id)
            ->orderBy('id')
            ->get()
            ->map(function ($seat) use ($bookedSeatIds) {
                return [
                    'id' => $seat->id,
                    'seat_code' => $seat->seat_code,
                    'is_available' => ! in_array($seat->id, $bookedSeatIds),
                ];
            });

        return response()->json([
            'status' => 'success',
            'message' => 'Status ketersediaan kursi berhasil diambil.',
            'data' => [
                'showtime' => new ShowtimeResource($showtime),
                'total_available' => $seats->where('is_available', true)->count(),
                'seats' => $seats->values(),
            ],
        ]);
    }
}