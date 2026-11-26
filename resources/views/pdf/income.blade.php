<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pendapatan — CineTix</title>
    <style>
        @page {
            margin: 26px 30px;
        }
        body {
            font-family: 'DejaVu Sans', Helvetica, Arial, sans-serif;
            font-size: 10px;
            color: #1e293b;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
        }

        /* Header Dokumen */
        .report-header {
            background-color: #0f172a;
            color: #ffffff;
            padding: 18px 22px;
            border-radius: 10px;
            border-bottom: 4px solid #f59e0b;
            margin-bottom: 16px;
        }
        .brand {
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }
        .brand-gold {
            color: #f59e0b;
        }
        .report-subtitle {
            font-size: 9.5px;
            color: #cbd5e1;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
        }
        .meta-right {
            text-align: right;
            font-size: 9px;
            color: #cbd5e1;
            line-height: 1.55;
            vertical-align: middle;
        }
        .meta-right strong {
            color: #ffffff;
        }

        /* Kartu Ringkasan KPI */
        .kpi-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 10px 0;
            margin: 0 -10px 18px -10px;
        }
        .kpi-card {
            width: 33.33%;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-top: 3px solid #0f172a;
            border-radius: 8px;
            padding: 12px 14px;
            vertical-align: top;
        }
        .kpi-card-gold {
            background-color: #fffbeb;
            border-color: #fde68a;
            border-top: 3px solid #f59e0b;
        }
        .kpi-label {
            font-size: 8.5px;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: #64748b;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .kpi-value {
            font-size: 15px;
            font-weight: bold;
            color: #0f172a;
        }
        .kpi-note {
            font-size: 8px;
            color: #64748b;
            margin-top: 3px;
        }

        /* Judul Section */
        .section-title {
            font-size: 11px;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding-left: 8px;
            border-left: 3px solid #f59e0b;
            margin: 14px 0 8px 0;
        }

        /* Tabel Data */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .data-table tr {
            page-break-inside: avoid;
        }
        .data-table thead th {
            background-color: #0f172a;
            color: #ffffff;
            font-size: 8.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 8px 9px;
            text-align: left;
            border-bottom: 2px solid #f59e0b;
        }
        .data-table tbody td {
            padding: 8px 9px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 9px;
            vertical-align: middle;
        }
        .data-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .data-table tfoot td {
            background-color: #0f172a;
            color: #ffffff;
            font-weight: bold;
            font-size: 10px;
            padding: 9px 10px;
            border-top: 2px solid #f59e0b;
        }

        /* Badge & Utilitas */
        .text-right {
            text-align: right !important;
        }
        .text-center {
            text-align: center !important;
        }
        .code-pill {
            font-family: 'DejaVu Sans Mono', monospace;
            font-size: 8.5px;
            font-weight: bold;
            background-color: #0f172a;
            color: #f59e0b;
            padding: 2px 6px;
            border-radius: 4px;
            display: inline-block;
            vertical-align: middle;
        }
        .seat-pill {
            font-weight: bold;
            background-color: #e0f2fe;
            color: #0369a1;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 8.5px;
            display: inline-block;
            vertical-align: middle;
        }
        .badge-status {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 4px;
            font-size: 8px;
            font-weight: bold;
            vertical-align: middle;
        }
        .status-paid {
            background-color: #dcfce7;
            color: #166534;
        }
        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }
        .status-cancelled {
            background-color: #fee2e2;
            color: #991b1b;
        }

        /* Footer Tanda Tangan */
        .footer-section {
            margin-top: 18px;
            page-break-inside: avoid;
        }
        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }
        .sign-box {
            width: 200px;
            text-align: center;
            font-size: 9px;
            color: #475569;
        }
        .sign-space {
            height: 48px;
        }
        .sign-name {
            font-weight: bold;
            color: #0f172a;
            border-top: 1px solid #94a3b8;
            padding-top: 4px;
        }
    </style>
</head>
<body>
    @php
        $records = $bookings
            ?? $paidBookings
            ?? $transactions
            ?? $incomes
            ?? \App\Models\Booking::with(['user', 'showtime.movie', 'showtime.studio', 'seat'])
                ->latest()
                ->get();

        $paidList = $records->filter(fn($b) => strtolower($b->status ?? 'paid') === 'paid');
        $totalIncome = $totalRevenue
            ?? $totalIncome
            ?? $paidList->sum(fn($b) => $b->total_price ?? ($b->showtime->price ?? 0));

        $paidCount = $paidList->count();
        $avgTicket = $paidCount > 0 ? round($totalIncome / $paidCount) : 0;

        $movieSummary = $paidList->groupBy(fn($b) => $b->showtime?->movie?->title ?? 'Lainnya')
            ->map(function ($items, $title) {
                return [
                    'title' => $title,
                    'tickets' => $items->count(),
                    'subtotal' => $items->sum(fn($b) => $b->total_price ?? ($b->showtime->price ?? 0)),
                ];
            })
            ->sortByDesc('subtotal');

        $adminName = auth()->user()?->name ?? 'Administrator CineTix';
    @endphp

    {{-- Header Laporan --}}
    <div class="report-header">
        <table class="meta-table">
            <tr>
                <td style="vertical-align: middle;">
                    <div class="brand">CINE<span class="brand-gold">TIX</span></div>
                    <div class="report-subtitle">Laporan Pendapatan Penjualan Tiket Bioskop</div>
                </td>
                <td class="meta-right">
                    <div>Dicetak pada: <strong>{{ now()->translatedFormat('d M Y, H:i') }} WIB</strong></div>
                    <div>Oleh: <strong>{{ $adminName }}</strong></div>
                    <div>Status Data: <strong>{{ $records->count() }} Transaksi Tercatat</strong></div>
                </td>
            </tr>
        </table>
    </div>

    {{-- Kartu Ringkasan Pendapatan --}}
    <table class="kpi-table">
        <tr>
            <td class="kpi-card kpi-card-gold">
                <div class="kpi-label">Total Pendapatan Lunas</div>
                <div class="kpi-value">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
                <div class="kpi-note">Akumulasi transaksi berstatus PAID</div>
            </td>
            <td class="kpi-card">
                <div class="kpi-label">Tiket Terjual (Paid)</div>
                <div class="kpi-value">{{ $paidCount }} Tiket</div>
                <div class="kpi-note">Dari total {{ $records->count() }} transaksi masuk</div>
            </td>
            <td class="kpi-card">
                <div class="kpi-label">Rata-Rata Harga Tiket</div>
                <div class="kpi-value">Rp {{ number_format($avgTicket, 0, ',', '.') }}</div>
                <div class="kpi-note">Nilai rata-rata per tiket terjual</div>
            </td>
        </tr>
    </table>

    {{-- Ringkasan Pendapatan per Judul Film --}}
    @if($movieSummary->isNotEmpty())
        <div class="section-title">Rekap Pendapatan per Film</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 35px;">No</th>
                    <th>Judul Film</th>
                    <th class="text-center" style="width: 110px;">Tiket Terjual</th>
                    <th class="text-right" style="width: 145px;">Subtotal Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($movieSummary as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $item['title'] }}</strong></td>
                        <td class="text-center">{{ $item['tickets'] }} Tiket</td>
                        <td class="text-right"><strong>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- Tabel Rincian Transaksi --}}
    <div class="section-title">Rincian Transaksi Pemesanan</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th style="width: 105px;">Kode Booking</th>
                <th>Penonton</th>
                <th>Film & Jadwal Tayang</th>
                <th class="text-center" style="width: 50px;">Kursi</th>
                <th class="text-center" style="width: 68px;">Status</th>
                <th class="text-right" style="width: 105px;">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $booking)
                @php
                    $showtime = $booking->showtime;
                    $movie = $showtime?->movie;
                    $studio = $showtime?->studio;
                    $seatLabel = $booking->seat?->seat_code ?? $booking->seat?->seat_number ?? $booking->seat?->name ?? '-';
                    $rawStatus = strtolower($booking->status ?? 'paid');
                    $amount = $booking->total_price ?? ($showtime->price ?? 0);
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><span class="code-pill">{{ $booking->booking_code }}</span></td>
                    <td>{{ $booking->user->name ?? 'Penonton' }}</td>
                    <td>
                        <strong>{{ $movie->title ?? '-' }}</strong><br>
                        <span style="color: #64748b; font-size: 8px;">
                            {{ $studio->name ?? 'Studio 1' }} •
                            {{ $showtime ? \Carbon\Carbon::parse($showtime->show_date)->translatedFormat('d M Y') : '-' }}
                            ({{ $showtime ? \Carbon\Carbon::parse($showtime->start_time)->format('H:i') : '-' }})
                        </span>
                    </td>
                    <td class="text-center"><span class="seat-pill">{{ $seatLabel }}</span></td>
                    <td class="text-center">
                        @if($rawStatus === 'paid')
                            <span class="badge-status status-paid">PAID</span>
                        @elseif($rawStatus === 'pending')
                            <span class="badge-status status-pending">PENDING</span>
                        @else
                            <span class="badge-status status-cancelled">{{ strtoupper($rawStatus) }}</span>
                        @endif
                    </td>
                    <td class="text-right"><strong>Rp {{ number_format($amount, 0, ',', '.') }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 24px; color: #64748b;">
                        Belum ada data transaksi pemesanan.
                    </td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6" class="text-right">TOTAL PENDAPATAN BERSIH (PAID)</td>
                <td class="text-right" style="color: #f59e0b;">Rp {{ number_format($totalIncome, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    {{-- Catatan & Kolom Pengesahan --}}
    <div class="footer-section">
        <table class="footer-table">
            <tr>
                <td style="vertical-align: bottom; font-size: 8.5px; color: #64748b;">
                    Dokumen ini dihasilkan secara otomatis oleh sistem <strong>CineTix</strong>.<br>
                    Hanya transaksi berstatus <strong>PAID</strong> yang dihitung ke dalam total pendapatan bersih.
                </td>
                <td align="right">
                    <div class="sign-box">
                        <div>Jakarta, {{ now()->translatedFormat('d M Y') }}</div>
                        <div>Mengetahui,</div>
                        <div class="sign-space"></div>
                        <div class="sign-name">{{ $adminName }}</div>
                    </div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>