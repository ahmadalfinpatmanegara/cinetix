<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Models\Booking;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ShowtimeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\ReportController;

Route::get('/', [BookingController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/showtimes/{showtime}/book', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/showtimes/{showtime}/book', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('bookings.my');
    Route::get('/bookings/{booking}/ticket', [ReportController::class, 'downloadTicket'])->name('bookings.ticket');
    Route::get('/my-bookings/download-all', [ReportController::class, 'downloadAllTickets'])->name('bookings.ticket.all');

    // Portal Pembayaran Simulasi, Auto-Cancel 10 Menit & Cancel Manual
    Route::get('/bookings/{booking}/pay', function (Request $request, Booking $booking) {
        abort_if($booking->user_id !== Auth::id(), 403);

        $batchIds = collect(explode(',', (string) $request->query('batch', $booking->id)))
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->values();

        $batchBookings = Booking::with(['showtime.movie', 'showtime.studio', 'seat'])
            ->where('user_id', Auth::id())
            ->whereIn('id', $batchIds)
            ->get();

        if ($batchBookings->isEmpty()) {
            $booking->load(['showtime.movie', 'showtime.studio', 'seat']);
            $batchBookings = collect([$booking]);
        }

        $first = $batchBookings->first();
        $expiresAt = $first->created_at->copy()->addMinutes(10);

        if ($first->status === 'pending' && now()->greaterThanOrEqualTo($expiresAt)) {
            Booking::whereIn('id', $batchBookings->pluck('id'))
                ->where('status', 'pending')
                ->update(['status' => 'cancelled']);

            return redirect()
                ->route('bookings.my')
                ->with('error', 'Waktu pembayaran (10 menit) telah habis. Pesanan otomatis dibatalkan.');
        }

        if ($first->status === 'cancelled') {
            return redirect()
                ->route('bookings.my')
                ->with('error', 'Pesanan ini sudah berstatus CANCELLED.');
        }

        return view('bookings.payment-mock', compact('booking', 'batchBookings', 'expiresAt'));
    })->name('bookings.pay.show');

    Route::post('/bookings/{booking}/pay', function (Request $request, Booking $booking) {
        abort_if($booking->user_id !== Auth::id(), 403);

        $request->validate([
            'payment_method' => 'required|string|max:80',
            'batch_ids'      => 'nullable|string',
        ]);

        $batchIds = collect(explode(',', (string) $request->input('batch_ids', $booking->id)))
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->values();

        $items = Booking::where('user_id', Auth::id())
            ->whereIn('id', $batchIds)
            ->get();

        $first = $items->first() ?? $booking;
        $expiresAt = $first->created_at->copy()->addMinutes(10);

        if (now()->greaterThanOrEqualTo($expiresAt)) {
            Booking::whereIn('id', $items->pluck('id'))
                ->where('status', 'pending')
                ->update(['status' => 'cancelled']);

            return redirect()
                ->route('bookings.my')
                ->with('error', 'Maaf, batas waktu pembayaran sudah habis sehingga pesanan otomatis dibatalkan.');
        }

        Booking::whereIn('id', $items->pluck('id'))
            ->where('status', 'pending')
            ->update(['status' => 'paid']);

        return redirect()
            ->route('bookings.my')
            ->with('success', 'Pembayaran (' . $request->payment_method . ') berhasil! Tiket Anda kini berstatus PAID.');
    })->name('bookings.pay.process');

    Route::post('/bookings/{booking}/cancel', function (Request $request, Booking $booking) {
        abort_if($booking->user_id !== Auth::id(), 403);

        $batchIds = collect(explode(',', (string) $request->input('batch_ids', $booking->id)))
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->values();

        $updated = Booking::where('user_id', Auth::id())
            ->whereIn('id', $batchIds)
            ->where('status', 'pending')
            ->update(['status' => 'cancelled']);

        if ($updated === 0) {
            return redirect()
                ->route('bookings.my')
                ->with('error', 'Pesanan sudah diproses sebelumnya dan tidak dapat dibatalkan.');
        }

        return redirect()
            ->route('bookings.my')
            ->with('success', 'Pesanan berhasil dibatalkan.');
    })->name('bookings.cancel');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/movies/download-template', [ReportController::class, 'downloadTemplate'])->name('movies.template');
    Route::post('/movies/import-excel', [ReportController::class, 'importMoviesExcel'])->name('movies.import');
    
    Route::resource('movies', MovieController::class);
    Route::resource('showtimes', ShowtimeController::class);

    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.updateStatus');
    
    Route::get('/reports/income-pdf', [ReportController::class, 'exportIncomePDF'])->name('reports.income');
    Route::get('/reports/bookings-excel', [ReportController::class, 'exportBookingsExcel'])->name('reports.excel.bookings');
});