<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BookingExport;
use App\Exports\MovieTemplateExport;
use App\Imports\MovieImport;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function downloadTicket(Booking $booking)
    {
        if (Auth::id() !== $booking->user_id && Auth::user()?->role !== 'admin') {
            abort(403);
        }

        // Otomatis batalkan jika pending lebih dari 10 menit
        if (strtolower($booking->status ?? '') === 'pending' && $booking->created_at->lte(now()->subMinutes(10))) {
            $booking->update(['status' => 'cancelled']);
        }

        // Tolak unduhan jika status bukan paid
        if (strtolower($booking->status ?? '') !== 'paid') {
            return redirect()
                ->route('bookings.my')
                ->with('error', 'Tiket tidak dapat diunduh karena status pesanan masih ' . strtoupper($booking->status) . '.');
        }

        $pdf = Pdf::loadView('pdf.ticket', compact('booking'));
        return $pdf->download('E-Ticket-' . $booking->booking_code . '.pdf');
    }

    public function downloadAllTickets()
    {
        Booking::where('user_id', Auth::id())
            ->where('status', 'pending')
            ->where('created_at', '<=', now()->subMinutes(10))
            ->update(['status' => 'cancelled']);

        $bookings = Booking::with(['showtime.movie', 'showtime.studio', 'seat', 'user'])
            ->where('user_id', Auth::id())
            ->where('status', 'paid')
            ->get();

        if ($bookings->isEmpty()) {
            return redirect()
                ->route('bookings.my')
                ->with('error', 'Tidak ada tiket yang berstatus Paid.');
        }

        $pdf = Pdf::loadView('pdf.all_tickets', compact('bookings'));
        return $pdf->download('Semua-E-Ticket-CineTix.pdf');
    }

    public function exportIncomePDF()
    {
        $bookings = Booking::with(['showtime.movie', 'user'])->where('status', 'paid')->get();
        $totalIncome = $bookings->sum('total_price');

        $pdf = Pdf::loadView('pdf.income', compact('bookings', 'totalIncome'));
        return $pdf->download('Laporan-Pendapatan.pdf');
    }

    public function exportBookingsExcel()
    {
        return Excel::download(new BookingExport, 'bookings.xlsx');
    }

    public function importBookingsExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        Excel::import(new \App\Imports\BookingImport, $request->file('file'));
        return back()->with('success', 'Data transaksi booking berhasil diimpor/diperbarui!');
    }

    public function importMoviesExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        Excel::import(new MovieImport, $request->file('file'));
        return back()->with('success', 'Data film berhasil diimpor!');
    }

    public function downloadTemplate()
    {
        return Excel::download(new MovieTemplateExport, 'template_film.xlsx');
    }
}