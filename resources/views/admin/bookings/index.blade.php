@extends('layouts.admin')

@section('title', 'Data Transaksi Booking — Panel Admin CineTix')

@push('styles')
<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<style>
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        padding: 1rem 1.25rem 0.5rem;
        font-size: 0.85rem;
        color: #475569;
    }
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        padding: 0.85rem 1.25rem 1rem;
        font-size: 0.85rem;
        color: #64748b;
    }
    .dataTables_wrapper .dataTables_filter input {
        border-radius: 0.55rem;
        border: 1px solid #cbd5e1;
        padding: 0.35rem 0.75rem;
        font-size: 0.85rem;
    }
    .dataTables_wrapper .dataTables_length select {
        border-radius: 0.55rem;
        border: 1px solid #cbd5e1;
        padding: 0.35rem 2rem 0.35rem 0.75rem;
        min-width: 68px;
        font-size: 0.85rem;
    }
    
    .dataTables_wrapper .dataTables_filter input:focus,
    .dataTables_wrapper .dataTables_length select:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 0 0.2rem rgba(245, 158, 11, 0.2);
        outline: none;
    }
    .page-item.active .page-link {
        background-color: #0f172a;
        border-color: #0f172a;
        color: #f59e0b;
        font-weight: 700;
    }
    .page-link {
        color: #0f172a;
        border-radius: 0.45rem;
        margin: 0 2px;
    }
    .page-link:hover {
        color: #d97706;
        background-color: #fffbeb;
    }
    .stat-mini-card {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
        background: #ffffff;
    }
</style>
@endpush

@section('content')
@php
    $routes = \Illuminate\Support\Facades\Route::getRoutes();

    $pdfUrl = url('/admin/income/pdf');
    $excelUrl = url('/admin/bookings/excel');
    $statusRouteObj = null;

    foreach ($routes as $route) {
        $uri = $route->uri();
        $name = $route->getName() ?? '';
        $methods = $route->methods();

        // Cari rute update status booking
        if ((str_contains($uri, 'admin/bookings') || str_contains($name, 'admin.bookings'))
            && str_contains($uri, '{')
            && (in_array('PATCH', $methods) || in_array('PUT', $methods) || in_array('POST', $methods))) {
            $statusRouteObj = $route;
        }

        if (!in_array('GET', $methods) || str_contains($uri, '{')) {
            continue;
        }

        // Cari rute PDF laporan pendapatan (income / report / pdf di area admin)
        if (
            (str_contains($uri, 'income') || str_contains($name, 'income') || str_contains($uri, 'laporan') || str_contains($name, 'report'))
            && !str_contains($uri, 'excel') && !str_contains($name, 'excel')
        ) {
            $pdfUrl = url($uri);
        } elseif (
            (str_contains($uri, 'admin') || str_contains($name, 'admin'))
            && (str_contains($uri, 'pdf') || str_contains($name, 'pdf'))
        ) {
            $pdfUrl = url($uri);
        }

        // Cari rute Ekspor Excel transaksi booking
        if (
            (str_contains($uri, 'admin') || str_contains($name, 'admin') || str_contains($uri, 'booking') || str_contains($name, 'booking'))
            && (str_contains($uri, 'excel') || str_contains($uri, 'export') || str_contains($name, 'excel') || str_contains($name, 'export'))
            && !str_contains($uri, 'movie') && !str_contains($name, 'movie')
        ) {
            $excelUrl = url($uri);
        }
    }

    $statusHttpMethod = 'PATCH';
    if ($statusRouteObj) {
        $m = $statusRouteObj->methods();
        if (in_array('PATCH', $m)) $statusHttpMethod = 'PATCH';
        elseif (in_array('PUT', $m)) $statusHttpMethod = 'PUT';
        elseif (in_array('POST', $m)) $statusHttpMethod = 'POST';
    }

    $bookings = $bookings
        ?? $allBookings
        ?? $transactions
        ?? \App\Models\Booking::with(['user', 'showtime.movie', 'showtime.studio', 'seat'])->latest()->get();

    $totalBookings = $bookings->count();
    $paidBookings = $bookings->filter(fn($b) => strtolower($b->status ?? '') === 'paid');
    $totalRevenue = $paidBookings->sum(fn($b) => $b->total_price ?? ($b->showtime->price ?? 0));
@endphp

<div class="container">
    {{-- Header Halaman & Tombol Ekspor --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge bg-dark text-warning px-3 py-2 rounded-pill mb-2">
                <i class="bi bi-receipt-cutoff me-1"></i> Laporan & Transaksi
            </span>
            <h2 class="fw-bold mb-1">Data Transaksi Booking</h2>
            <p class="text-muted small mb-0">Pantau pemesanan tiket penonton, ubah status pembayaran, dan unduh laporan pendapatan.</p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ $pdfUrl }}" class="btn btn-outline-danger rounded-pill px-3">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Unduh Laporan Pendapatan (PDF)
            </a>
            <a href="{{ $excelUrl }}" class="btn btn-dark rounded-pill px-3">
                <i class="bi bi-file-earmark-spreadsheet-fill text-warning me-1"></i> Ekspor Excel
            </a>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger d-flex align-items-center gap-2 mb-4">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    {{-- Kartu Ringkasan Singkat --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-mini-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-dark text-warning d-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                        <i class="bi bi-ticket-perforated-fill fs-5"></i>
                    </div>
                    <div>
                        <div class="small text-muted">Total Transaksi</div>
                        <div class="fs-5 fw-bold text-dark">{{ $totalBookings }} Tiket</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-mini-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                        <i class="bi bi-patch-check-fill fs-5"></i>
                    </div>
                    <div>
                        <div class="small text-muted">Pembayaran Lunas (Paid)</div>
                        <div class="fs-5 fw-bold text-dark">{{ $paidBookings->count() }} Tiket</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-mini-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-warning bg-opacity-25 text-dark d-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                        <i class="bi bi-cash-stack fs-5"></i>
                    </div>
                    <div>
                        <div class="small text-muted">Total Pendapatan</div>
                        <div class="fs-5 fw-bold text-dark">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Grafik Analitik Transaksi --}}
    @php
        $chartMovieGroups = $paidBookings->groupBy(fn($b) => $b->showtime?->movie?->title ?? 'Lainnya');
        $chartMovieLabels = $chartMovieGroups->keys()->values();
        $chartMovieRevenues = $chartMovieGroups->map(
            fn($items) => $items->sum(fn($b) => $b->total_price ?? ($b->showtime->price ?? 0))
        )->values();

        $paidTotalCount = $bookings->filter(fn($b) => strtolower($b->status ?? '') === 'paid')->count();
        $pendingTotalCount = $bookings->filter(fn($b) => strtolower($b->status ?? '') === 'pending')->count();
        $cancelledTotalCount = $bookings->filter(
            fn($b) => !in_array(strtolower($b->status ?? ''), ['paid', 'pending'])
        )->count();
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-bar-chart-fill text-warning me-2"></i> Pendapatan per Film (Paid)</span>
                    <span class="small text-secondary">Rupiah (Rp)</span>
                </div>
                <div class="card-body bg-white p-3 p-md-4" style="height: 290px;">
                    <canvas id="revenueByMovieChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-pie-chart-fill text-warning me-2"></i> Status Transaksi
                </div>
                <div class="card-body bg-white p-3 p-md-4" style="height: 290px;">
                    <canvas id="bookingStatusChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Transaksi --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-table text-warning me-2"></i> Riwayat Pemesanan Tiket</span>
            <span class="badge bg-warning text-dark rounded-pill px-3">Total: {{ $totalBookings }} Data</span>
        </div>

        <div class="table-responsive">
            <table id="bookingsTable" class="table align-middle w-100">
                <thead>
                    <tr>
                        <th style="width: 55px;">No</th>
                        <th>Kode Booking</th>
                        <th>Pemesan</th>
                        <th>Film & Jadwal</th>
                        <th>Kursi</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th style="width: 210px;">Ubah Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $index => $booking)
                        @php
                            $showtime = $booking->showtime;
                            $movie = $showtime?->movie;
                            $studio = $showtime?->studio;
                            $seatLabel = $booking->seat?->seat_code ?? $booking->seat?->seat_number ?? $booking->seat?->name ?? '-';
                            $rawStatus = strtolower($booking->status ?? 'paid');
                            $statusLabel = strtoupper($rawStatus);

                            $updateUrl = $statusRouteObj
                                ? url(preg_replace('/\{[^}]+\}/', $booking->id, $statusRouteObj->uri()))
                                : url('/admin/bookings/' . $booking->id . '/status');
                        @endphp
                        <tr>
                            <td class="fw-semibold text-muted">{{ $index + 1 }}</td>
                            <td>
                                <span class="badge bg-dark text-warning font-monospace px-3 py-2 rounded-pill">
                                    {{ $booking->booking_code }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">
                                    <i class="bi bi-person-circle text-muted me-1"></i>{{ $booking->user->name ?? 'Penonton' }}
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $movie->title ?? '-' }}</div>
                                <div class="text-muted small">
                                    {{ $studio->name ?? 'Studio 1' }} •
                                    {{ $showtime ? \Carbon\Carbon::parse($showtime->show_date)->translatedFormat('d M Y') : '-' }}
                                    ({{ $showtime ? \Carbon\Carbon::parse($showtime->start_time)->format('H:i') : '-' }})
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark fw-bold px-2 py-1">{{ $seatLabel }}</span>
                            </td>
                            <td class="fw-bold text-dark text-nowrap">
                                Rp {{ number_format($booking->total_price ?? ($showtime->price ?? 0), 0, ',', '.') }}
                            </td>
                            <td>
                                @if($rawStatus === 'paid')
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill">
                                        <i class="bi bi-check-circle-fill me-1"></i> {{ $statusLabel }}
                                    </span>
                                @elseif($rawStatus === 'pending')
                                    <span class="badge bg-warning bg-opacity-25 text-dark border border-warning px-3 py-2 rounded-pill">
                                        <i class="bi bi-hourglass-split me-1"></i> {{ $statusLabel }}
                                    </span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-3 py-2 rounded-pill">
                                        <i class="bi bi-x-circle-fill me-1"></i> {{ $statusLabel }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ $updateUrl }}" method="POST" class="d-flex align-items-center gap-2 m-0">
                                    @csrf
                                    @if($statusHttpMethod !== 'POST')
                                        @method($statusHttpMethod)
                                    @endif
                                    <select name="status" class="form-select form-select-sm" style="min-width: 110px;">
                                        <option value="paid" {{ $rawStatus === 'paid' ? 'selected' : '' }}>Paid</option>
                                        <option value="pending" {{ $rawStatus === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="cancelled" {{ $rawStatus === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    <button type="submit" class="btn btn-gold btn-sm px-3">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const movieCanvas = document.getElementById('revenueByMovieChart');
        if (movieCanvas) {
            const movieLabels = @json($chartMovieLabels);
            const movieValues = @json($chartMovieRevenues);

            new Chart(movieCanvas, {
                type: 'bar',
                data: {
                    labels: movieLabels.length ? movieLabels : ['Belum ada transaksi PAID'],
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: movieValues.length ? movieValues : [0],
                        backgroundColor: 'rgba(245, 158, 11, 0.85)',
                        borderColor: '#d97706',
                        borderWidth: 1.5,
                        borderRadius: 8,
                        maxBarThickness: 48
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            titleColor: '#f59e0b',
                            bodyColor: '#ffffff',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: function (ctx) {
                                    const val = Number(ctx.parsed.y || 0);
                                    return ' Rp ' + val.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: {
                                color: '#334155',
                                font: { weight: '600', size: 11 }
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: '#e2e8f0' },
                            ticks: {
                                color: '#64748b',
                                font: { size: 11 },
                                callback: function (value) {
                                    return 'Rp ' + Number(value).toLocaleString('id-ID');
                                }
                            }
                        }
                    }
                }
            });
        }

        const statusCanvas = document.getElementById('bookingStatusChart');
        if (statusCanvas) {
            new Chart(statusCanvas, {
                type: 'doughnut',
                data: {
                    labels: ['Paid', 'Pending', 'Cancelled'],
                    datasets: [{
                        data: [
                            {{ $paidTotalCount }},
                            {{ $pendingTotalCount }},
                            {{ $cancelledTotalCount }}
                        ],
                        backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
                        borderColor: '#ffffff',
                        borderWidth: 2,
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '64%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#334155',
                                usePointStyle: true,
                                padding: 14,
                                font: { size: 11, weight: '600' }
                            }
                        },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            titleColor: '#f59e0b',
                            bodyColor: '#ffffff',
                            padding: 10,
                            cornerRadius: 8
                        }
                    }
                }
            });
        }
    });
</script>

<script>
    $(document).ready(function () {
        $('#bookingsTable').DataTable({
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ transaksi",
                infoEmpty: "Belum ada data transaksi",
                zeroRecords: "Data transaksi tidak ditemukan",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Berikutnya"
                }
            },
            columnDefs: [
                { orderable: false, targets: [7] }
            ]
        });
    });
</script>
@endpush