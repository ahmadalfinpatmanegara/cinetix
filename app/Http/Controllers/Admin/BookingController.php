<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $bookings = Booking::with(['user', 'showtime.movie', 'showtime.studio', 'seat'])
                ->select('bookings.*')
                ->latest();

            return DataTables::of($bookings)
                ->addIndexColumn()
                ->addColumn('customer', function ($row) {
                    return $row->user->name ?? '-';
                })
                ->addColumn('movie_info', function ($row) {
                    $title = $row->showtime->movie->title ?? '-';
                    $studio = $row->showtime->studio->name ?? '-';
                    $date = \Carbon\Carbon::parse($row->showtime->show_date)->format('d M Y');
                    $time = \Carbon\Carbon::parse($row->showtime->start_time)->format('H:i');

                    return "<strong>{$title}</strong><br><small class='text-muted'>{$studio} | {$date} ({$time})</small>";
                })
                ->addColumn('seat_code', function ($row) {
                    $code = $row->seat->seat_code ?? '-';
                    return "<span class='badge bg-info text-dark'>{$code}</span>";
                })
                ->editColumn('total_price', function ($row) {
                    return 'Rp ' . number_format($row->total_price, 0, ',', '.');
                })
                ->editColumn('status', function ($row) {
                    $badge = match ($row->status) {
                        'paid' => 'bg-success',
                        'cancelled' => 'bg-danger',
                        default => 'bg-warning text-dark',
                    };
                    return "<span class='badge {$badge}'>" . strtoupper($row->status) . "</span>";
                })
                ->addColumn('action', function ($row) {
                    $updateUrl = route('admin.bookings.updateStatus', $row->id);
                    $csrf = csrf_field();
                    $method = method_field('PATCH');

                    $paidSelected = $row->status === 'paid' ? 'selected' : '';
                    $pendingSelected = $row->status === 'pending' ? 'selected' : '';
                    $cancelledSelected = $row->status === 'cancelled' ? 'selected' : '';

                    return "
                        <form action='{$updateUrl}' method='POST' class='d-flex gap-1'>
                            {$csrf}
                            {$method}
                            <select name='status' class='form-select form-select-sm' style='width: 115px;'>
                                <option value='pending' {$pendingSelected}>Pending</option>
                                <option value='paid' {$paidSelected}>Paid</option>
                                <option value='cancelled' {$cancelledSelected}>Cancelled</option>
                            </select>
                            <button type='submit' class='btn btn-sm btn-primary'>Simpan</button>
                        </form>
                    ";
                })
                ->rawColumns(['movie_info', 'seat_code', 'status', 'action'])
                ->make(true);
        }

        return view('admin.bookings.index');
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => ['required', 'in:pending,paid,cancelled'],
        ]);

        $booking->update([
            'status' => $request->status,
        ]);

        return back()->with('success', "Status transaksi {$booking->booking_code} berhasil diperbarui.");
    }
}