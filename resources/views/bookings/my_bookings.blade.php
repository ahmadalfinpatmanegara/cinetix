@extends('layouts.app')

@section('title', 'CineTix — Tiket Saya')

@section('content')
<div class="container">
    {{-- Header Halaman --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <span class="badge bg-dark text-warning px-3 py-2 rounded-pill mb-2">
                <i class="bi bi-ticket-perforated-fill me-1"></i> E-Ticket Bioskop
            </span>
            <h2 class="fw-bold mb-1">Tiket Saya</h2>
            <p class="text-muted mb-0">Daftar tiket yang sudah kamu pesan beserta bukti unduhan PDF.</p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if(isset($bookings) && $bookings->filter(fn($b) => strtolower($b->status ?? '') === 'paid')->isNotEmpty())
                <a href="{{ route('bookings.ticket.all') }}" class="btn btn-outline-danger rounded-pill px-4">
                    <i class="bi bi-file-earmark-pdf-fill me-1"></i> Unduh Semua (PDF)
                </a>
            @endif
            <a href="{{ route('home') }}" class="btn btn-gold rounded-pill px-4">
                <i class="bi bi-plus-circle-fill me-1"></i> Pesan Tiket Lagi
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 d-flex align-items-center gap-2 mb-4">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-4 d-flex align-items-center gap-2 mb-4">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    {{-- Daftar Kartu E-Ticket --}}
    <div class="row g-3">
        @forelse($bookings as $booking)
            @php
                $showtime = $booking->showtime;
                $movie = $showtime?->movie;
                $studio = $showtime?->studio;
                $seatLabel = $booking->seat?->seat_code ?? $booking->seat?->seat_number ?? $booking->seat?->name ?? '-';
                $status = strtoupper($booking->status ?? 'PAID');

                $posterUrl = ($movie && $movie->poster_path)
                    ? (\Illuminate\Support\Str::startsWith($movie->poster_path, ['http://', 'https://'])
                        ? $movie->poster_path
                        : (file_exists(public_path($movie->poster_path))
                            ? asset($movie->poster_path)
                            : asset('storage/' . $movie->poster_path)))
                    : 'https://placehold.co/300x450/0f172a/f59e0b?text=CineTix';
            @endphp

            <div class="col-12">
                <div class="card rounded-4 border-0 shadow-sm overflow-hidden">
                    <div class="row g-0">
                        {{-- Poster Film --}}
                        <div class="col-4 col-sm-3 col-md-2 bg-dark" style="min-height: 175px;">
                            <img src="{{ $posterUrl }}"
                                alt="{{ $movie->title ?? 'Poster Film' }}"
                                class="w-100 h-100 object-fit-cover"
                                style="min-height: 175px; max-height: 210px;"
                                onerror="this.src='https://placehold.co/300x450/0f172a/f59e0b?text=CineTix'">
                        </div>

                        {{-- Detail Tiket --}}
                        <div class="col-8 col-sm-9 col-md-7 p-3 p-md-4">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                <span class="badge bg-dark text-warning font-monospace px-3 py-2 rounded-pill">
                                    {{ $booking->booking_code }}
                                </span>
                                @if($status === 'PAID')
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill">
                                        <i class="bi bi-patch-check-fill me-1"></i> {{ $status }}
                                    </span>
                                @elseif($status === 'PENDING')
                                    <span class="badge bg-warning bg-opacity-10 text-dark border border-warning px-3 py-2 rounded-pill">
                                        <i class="bi bi-hourglass-split me-1"></i> {{ $status }}
                                    </span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-3 py-2 rounded-pill">
                                        <i class="bi bi-x-circle-fill me-1"></i> {{ $status }}
                                    </span>
                                @endif
                            </div>

                            <h5 class="fw-bold mb-3">{{ $movie->title ?? 'Judul Film' }}</h5>

                            <div class="row g-2 small text-muted">
                                <div class="col-sm-6">
                                    <i class="bi bi-building text-warning me-1"></i>
                                    <strong class="text-dark">{{ $studio->name ?? 'Studio 1' }}</strong>
                                </div>
                                <div class="col-sm-6">
                                    <i class="bi bi-grid-3x3-gap-fill text-warning me-1"></i>
                                    Kursi: <span class="badge bg-info text-dark fw-bold">{{ $seatLabel }}</span>
                                </div>
                                <div class="col-12">
                                    <i class="bi bi-calendar-event text-warning me-1"></i>
                                    {{ $showtime ? \Carbon\Carbon::parse($showtime->show_date)->translatedFormat('d M Y') : '-' }},
                                    <strong class="text-dark">
                                        {{ $showtime ? \Carbon\Carbon::parse($showtime->start_time)->format('H:i') : '-' }} WIB
                                    </strong>
                                </div>
                            </div>
                        </div>

                        {{-- Potongan Kanan: Harga & Aksi Berdasarkan Status --}}
                        <div class="col-12 col-md-3 p-3 p-md-4 bg-light border-start d-flex flex-row flex-md-column justify-content-between justify-content-md-center align-items-center align-items-md-end gap-2">
                            <div class="text-start text-md-end">
                                <small class="text-muted d-block">Total Pembayaran</small>
                                <span class="fs-5 fw-bold text-dark">
                                    Rp {{ number_format($booking->total_price ?? ($showtime->price ?? 0), 0, ',', '.') }}
                                </span>
                            </div>

                            @if($status === 'PAID')
                                <a href="{{ route('bookings.ticket', $booking->id) }}" class="btn btn-dark btn-sm rounded-pill px-4 py-2">
                                    <i class="bi bi-download text-warning me-1"></i> Unduh Tiket
                                </a>
                            @elseif($status === 'PENDING')
                                <a href="{{ route('bookings.pay.show', $booking->id) }}" class="btn btn-warning btn-sm fw-semibold rounded-pill px-4 py-2">
                                    <i class="bi bi-credit-card me-1"></i> Bayar Sekarang
                                </a>
                                <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Batalkan pesanan tiket ini?')">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3 py-1">
                                    Batalkan
                                </button>
                                </form>
                            @else
                                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3 py-2" disabled>
                                    <i class="bi bi-x-circle me-1"></i> Tiket Dibatalkan
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 rounded-4 text-center py-5 px-3">
                    <div class="card-body">
                        <i class="bi bi-ticket-detailed fs-1 text-warning d-block mb-2"></i>
                        <h5 class="fw-bold">Belum Ada Tiket yang Dipesan</h5>
                        <p class="text-muted mb-4">Yuk pilih film favoritmu dan amankan kursi terbaik sekarang.</p>
                        <a href="{{ route('home') }}" class="btn btn-gold rounded-pill px-4">
                            <i class="bi bi-film me-1"></i> Lihat Film & Jadwal
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection