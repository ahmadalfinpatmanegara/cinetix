<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Semua E-Ticket — CineTix</title>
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
        .doc-banner {
            background-color: #0f172a;
            color: #ffffff;
            padding: 16px 22px;
            border-radius: 10px;
            border-left: 5px solid #f59e0b;
            margin-bottom: 18px;
        }
        .doc-title {
            font-size: 16px;
            font-weight: bold;
            margin: 0 0 4px 0;
        }
        .doc-sub {
            font-size: 10px;
            color: #cbd5e1;
            margin: 0;
        }
        .ticket-wrapper {
            width: 100%;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 18px;
            page-break-inside: avoid;
        }
        .ticket-header {
            background-color: #0f172a;
            color: #ffffff;
            padding: 14px 22px;
            border-bottom: 4px solid #f59e0b;
        }
        .brand {
            font-size: 19px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .brand-gold {
            color: #f59e0b;
        }
        .header-tag {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 1.4px;
            color: #94a3b8;
            text-align: right;
        }
        .main-table {
            width: 100%;
            border-collapse: collapse;
        }
        .left-stub {
            width: 68%;
            padding: 18px 22px;
            vertical-align: top;
            border-right: 2px dashed #cbd5e1;
        }
        .right-stub {
            width: 32%;
            padding: 18px 16px;
            vertical-align: middle;
            text-align: center;
            background-color: #f8fafc;
        }
        .movie-label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #d97706;
            font-weight: bold;
            margin-bottom: 3px;
        }
        .movie-title {
            font-size: 18px;
            font-weight: bold;
            color: #0f172a;
            margin: 0 0 5px 0;
        }
        .movie-meta {
            font-size: 10px;
            color: #64748b;
            margin-bottom: 14px;
        }
        .info-grid {
            width: 100%;
            border-collapse: collapse;
        }
        .info-grid td {
            width: 50%;
            padding: 6px 10px 6px 0;
            vertical-align: top;
        }
        .info-label {
            font-size: 8.5px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #64748b;
            margin-bottom: 2px;
        }
        .info-value {
            font-size: 12px;
            font-weight: bold;
            color: #0f172a;
        }
        .seat-badge {
            display: inline-block;
            background-color: #0f172a;
            color: #f59e0b;
            padding: 2px 9px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-paid {
            display: inline-block;
            background-color: #dcfce7;
            color: #166534;
            padding: 2px 8px;
            border-radius: 5px;
            font-size: 9.5px;
            font-weight: bold;
            vertical-align: middle;
            margin-left: 6px;
        }
        .qr-box {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 8px;
            display: inline-block;
            margin-bottom: 8px;
        }
        .booking-code {
            font-family: 'DejaVu Sans Mono', monospace;
            font-size: 12px;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: 1px;
            margin-bottom: 3px;
        }
        .scan-note {
            font-size: 8.5px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }
        .ticket-footer {
            background-color: #f1f5f9;
            padding: 8px 22px;
            font-size: 9.5px;
            color: #475569;
            border-top: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>
    @php
        $ownerName = $bookings->first()?->user?->name ?? auth()->user()?->name ?? 'Penonton';
    @endphp

    {{-- Ringkasan Dokumen --}}
    <div class="doc-banner">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td>
                    <div class="doc-title">CINE<span class="brand-gold">TIX</span> — Rekap E-Ticket Penonton</div>
                    <p class="doc-sub">Pemilik Akun: <strong>{{ $ownerName }}</strong> • Total: <strong>{{ $bookings->count() }} Tiket</strong></p>
                </td>
                <td style="text-align: right; font-size: 9.5px; color: #94a3b8; vertical-align: middle;">
                    Dicetak: {{ now()->translatedFormat('d M Y, H:i') }} WIB
                </td>
            </tr>
        </table>
    </div>

    @forelse($bookings as $booking)
        @php
            $showtime = $booking->showtime;
            $movie = $showtime?->movie;
            $studio = $showtime?->studio;
            $seatLabel = $booking->seat?->seat_code ?? $booking->seat?->seat_number ?? $booking->seat?->name ?? '-';
            $status = strtoupper($booking->status ?? 'PAID');

            $qrBase64 = null;
            try {
                $ctx = stream_context_create(['http' => ['timeout' => 2]]);
                $qrRaw = @file_get_contents(
                    'https://api.qrserver.com/v1/create-qr-code/?size=140x140&margin=4&data=' . urlencode($booking->booking_code),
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
            <div class="ticket-header">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td class="brand">CINE<span class="brand-gold">TIX</span></td>
                        <td class="header-tag">Official Cinema E-Ticket • Ticket #{{ $loop->iteration }}</td>
                    </tr>
                </table>
            </div>

            <table class="main-table">
                <tr>
                    <td class="left-stub">
                        <div class="movie-label">Now Showing</div>
                        <h2 class="movie-title">{{ $movie->title ?? 'Judul Film' }}</h2>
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
                                    <div class="info-value">{{ $booking->user->name ?? $ownerName }}</div>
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
                                <img src="{{ $qrBase64 }}" alt="QR {{ $booking->booking_code }}" style="width: 112px; height: 112px; display: block;">
                            @else
                                <div style="width: 112px; height: 112px; line-height: 112px; font-size: 10px; color: #64748b; border: 1px dashed #94a3b8;">
                                    QR OFFLINE
                                </div>
                            @endif
                        </div>
                        <div class="booking-code">{{ $booking->booking_code }}</div>
                        <div class="scan-note">Scan di Pintu Studio</div>
                    </td>
                </tr>
            </table>

            <div class="ticket-footer">
                Tunjukkan E-Ticket dan QR Code ini kepada petugas pintu studio 15 menit sebelum film dimulai.
            </div>
        </div>
    @empty
        <div style="text-align: center; padding: 40px; background: #ffffff; border-radius: 10px; border: 1px solid #cbd5e1;">
            <strong>Belum ada data tiket yang bisa dicetak.</strong>
        </div>
    @endforelse
</body>
</html>