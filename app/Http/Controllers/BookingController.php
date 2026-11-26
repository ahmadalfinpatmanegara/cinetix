<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Showtime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    private function cancelExpiredBookings(): void
    {
        Booking::where('status', 'pending')
            ->where('created_at', '<=', now()->subMinutes(10))
            ->update(['status' => 'cancelled']);
    }

    public function index()
    {
        $showtimes = Showtime::with(['movie', 'studio'])
            ->orderBy('show_date')
            ->orderBy('start_time')
            ->get();

        return view('bookings.index', compact('showtimes'));
    }

    public function create(Showtime $showtime)
    {
        $this->cancelExpiredBookings();

        $showtime->load(['movie', 'studio.seats']);

        $bookedSeatIds = Booking::where('showtime_id', $showtime->id)
            ->where('status', '!=', 'cancelled')
            ->pluck('seat_id')
            ->toArray();

        $seatsByRow = $showtime->studio->seats
            ->sortBy('seat_code')
            ->groupBy(fn ($seat) => substr($seat->seat_code, 0, 1));

        return view('bookings.create', compact('showtime', 'seatsByRow', 'bookedSeatIds'));
    }

    public function store(Request $request, Showtime $showtime)
    {
        $this->cancelExpiredBookings();

        $request->validate([
            'seat_ids'   => ['required', 'array', 'min:1'],
            'seat_ids.*' => ['exists:seats,id'],
        ], [
            'seat_ids.required' => 'Silakan pilih minimal 1 kursi terlebih dahulu.',
        ]);

        try {
            $createdBookings = DB::transaction(function () use ($request, $showtime) {
                $alreadyBooked = Booking::where('showtime_id', $showtime->id)
                    ->whereIn('seat_id', $request->seat_ids)
                    ->where('status', '!=', 'cancelled')
                    ->lockForUpdate()
                    ->exists();

                if ($alreadyBooked) {
                    throw new \Exception('Maaf, salah satu kursi yang dipilih baru saja dipesan pengguna lain.');
                }

                $bookings = [];
                foreach ($request->seat_ids as $seatId) {
                    $bookings[] = Booking::create([
                        'booking_code' => 'TIX-' . strtoupper(Str::random(8)),
                        'user_id'      => Auth::id(),
                        'showtime_id'  => $showtime->id,
                        'seat_id'      => $seatId,
                        'total_price'  => $showtime->price,
                        'status'       => 'pending',
                    ]);
                }

                return $bookings;
            });

            $firstBooking = $createdBookings[0];
            $batchIds = collect($createdBookings)->pluck('id')->implode(',');

            return redirect()
                ->route('bookings.pay.show', ['booking' => $firstBooking->id, 'batch' => $batchIds])
                ->with('info', 'Pesanan tiket berhasil dibuat dengan status PENDING. Silakan selesaikan pembayaran dalam 10 menit.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function myBookings()
    {
        $this->cancelExpiredBookings();

        $bookings = Booking::with(['showtime.movie', 'showtime.studio', 'seat'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('bookings.my_bookings', compact('bookings'));
    }
}