<?php

namespace App\Exports;

use App\Models\Booking;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BookingExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection(): Collection
    {
        return Booking::with(['user', 'showtime.movie', 'seat'])->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Kode Booking',
            'Nama User',
            'Film',
            'Kursi',
            'Total Harga',
            'Status',
            'Tanggal Dibuat'
        ];
    }

    public function map($booking): array
    {
        return [
            $booking->id,
            $booking->booking_code,
            $booking->user->name ?? '-',
            $booking->showtime->movie->title ?? '-',
            $booking->seat->seat_code ?? '-',
            $booking->total_price,
            $booking->status,
            $booking->created_at,
        ];
    }
}
