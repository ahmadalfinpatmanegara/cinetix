<?php

namespace App\Imports;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BookingImport implements ToModel, WithHeadingRow
{
    public function model(array $row): ?Model
    {
        if (empty($row['kode_booking']) && empty($row['id'])) {
            return null;
        }

        // Jika data sudah ada berdasarkan ID atau Kode Booking, update statusnya
        $booking = null;
        if (!empty($row['id'])) {
            $booking = Booking::find($row['id']);
        } elseif (!empty($row['kode_booking'])) {
            $booking = Booking::where('booking_code', $row['kode_booking'])->first();
        }

        if ($booking) {
            $booking->update([
                'status' => $row['status'] ?? $booking->status
            ]);
            return $booking;
        }

        return null;
    }
}
