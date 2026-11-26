<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Ticket {{ $booking->booking_code }}</title>
    <style>
        @page {
            margin: 24px;
        }
        body {
            font-family: 'DejaVu Sans', Helvetica, Arial, sans-serif;
            background-color: #f4f6f9;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }
        .ticket-wrapper {
            width: 100%;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            overflow: hidden;
        }
        .ticket-header {
            background-color: #0f172a;
            color: #ffffff;
            padding: 18px 24px;
            border-bottom: 4px solid #f59e0b;
        }
        .brand {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .brand-gold {
            color: #f59e0b;
        }
        .header-tag {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #94a3b8;
            text-align: right;
        }
        .main-table {
            width: 100%;
            border-collapse: collapse;
        }
        .left-stub {
            width: 68%;
            padding: 22px 24px;
            vertical-align: top;
            border-right: 2px dashed #cbd5e1;
        }
        .right-stub {
            width: 32%;
            padding: 22px 18px;
            vertical-align: middle;
            text-align: center;
            background-color: #f8fafc;
        }
        .movie-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #d97706;
            font-weight: bold;
            margin-bottom: 4px;
        }
        .movie-title {
            font-size: 20px;
            font-weight: bold;
            color: #0f172a;
            margin: 0 0 6px 0;
        }
        .movie-meta {
            font-size: 11px;
            color: #64748b;
            margin-bottom: 18px;
        }
        .info-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .info-grid td {
            width: 50%;
            padding: 8px 10px 8px 0;
            vertical-align: top;
        }
        .info-label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #64748b;
            margin-bottom: 3px;
        }
        .info-value {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
        }
        .seat-badge {
            display: inline-block;
            background-color: #0f172a;
            color: #f59e0b;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
        }
        .status-paid {
            display: inline-block;
            background-color: #dcfce7;
            color: #166534;
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: bold;
            vertical-align: middle;
            margin-left: 6px;
        }
        .qr-box {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px;
            display: inline-block;
            margin-bottom: 10px;
        }
        .booking-code {
            font-family: 'DejaVu Sans Mono', monospace;
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }
        .scan-note {
            font-size: 9px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }
        .ticket-footer {
            background-color: #f1f5f9;
            padding: 10px 24px;
            font-size: 10px;
            color: #475569;
            border-top: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>
    @php
        $showtime = $booking->showtime;
        $movie = $showtime?->movie;
        $studio = $showtime?->studio;
        $seatLabel = $booking->seat?->seat_code ?? $booking->seat?->seat_number ?? $booking->seat?->name ?? '-';
        $status = strtoupper($booking->status ?? 'PAID');

        $qrBase64 = null;
        try {
            $ctx = stream_context_create(['http' => ['timeout' => 3]]);
            $qrRaw = @file_get_contents(
                'https://api.qrserver.com/v1/create-qr-code/?size=150x150&margin=4&data=' . urlencode($booking->booking_code),
                false,
                $ctx
            );
            if ($qrRaw) {
                $qrBase64 = 'data:image/png;base64,' . base64_encode($qrRaw);
            }
        } catch (\Throwable $e) {
            $qrBase64 = null;
        }
    @endphp

    <div class="ticket-wrapper">
        {{-- Header Gelap & Aksen Emas --}}
        <div class="ticket-header">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td class="brand">CINE<span class="brand-gold">TIX</span></td>
                    <td class="header-tag">Official Cinema E-Ticket</td>
                </tr>
            </table>
        </div>

        {{-- Konten Utama & Sobekan QR --}}
        <table class="main-table">
            <tr>
                <td class="left-stub">
                    <div class="movie-label">Now Showing</div>
                    <h1 class="movie-title">{{ $movie->title ?? 'Judul Film' }}</h1>
                    <div class="movie-meta">
                        {{ $movie->genre ?? 'Cinema' }} • {{ $movie->duration_minutes ?? 120 }} Menit
                    </div>

                    <table class="info-grid">
                        <tr>
                            <td>
                                <div class="info-label">Studio</div>
                                <div class="info-value">{{ $studio->name ?? 'Studio 1' }}</div>
                            </td>
                            <td>
                                <div class="info-label">Nomor Kursi</div>
                                <div><span class="seat-badge">{{ $seatLabel }}</span></div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="info-label">Tanggal Tayang</div>
                                <div class="info-value">
                                    {{ $showtime ? \Carbon\Carbon::parse($showtime->show_date)->translatedFormat('d M Y') : '-' }}
                                </div>
                            </td>
                            <td>
                                <div class="info-label">Jam Mulai</div>
                                <div class="info-value">
                                    {{ $showtime ? \Carbon\Carbon::parse($showtime->start_time)->format('H:i') : '-' }} WIB
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="info-label">Nama Penonton</div>
                                <div class="info-value">{{ $booking->user->name ?? auth()->user()?->name ?? 'Penonton' }}</div>
                            </td>
                            <td>
                                <div class="info-label">Total Bayar & Status</div>
                                <div class="info-value">
                                    <span style="vertical-align: middle;">Rp {{ number_format($booking->total_price ?? ($showtime->price ?? 0), 0, ',', '.') }}</span>
                                    <span class="status-paid">{{ $status }}</span>
                                </div>
                            </td>
                        </tr>
                    </table>
                </td>

                <td class="right-stub">
                    <div class="qr-box">
                        @if($qrBase64)
                            <img src="{{ $qrBase64 }}" alt="QR {{ $booking->booking_code }}" style="width: 125px; height: 125px; display: block;">
                        @else
                            <div style="width: 125px; height: 125px; line-height: 125px; font-size: 11px; color: #64748b; border: 1px dashed #94a3b8;">
                                QR OFFLINE
                            </div>
                        @endif
                    </div>
                    <div class="booking-code">{{ $booking->booking_code }}</div>
                    <div class="scan-note">Scan di Pintu Studio</div>
                </td>
            </tr>
        </table>

        {{-- Footer Panduan --}}
        <div class="ticket-footer">
            Harap tunjukkan E-Ticket dan QR Code ini kepada petugas bioskop 15 menit sebelum jadwal tayang dimulai.
        </div>
    </div>
</body>
</html>