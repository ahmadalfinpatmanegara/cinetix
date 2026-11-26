@extends('layouts.app')

@section('title', 'CineTix — Jadwal Tayang Film')

@section('content')

@push('styles')
    <style>
        @media (max-width: 767.98px) {
        .hero-banner-item,
        .carousel-item > div {
            min-height: auto !important;
            padding: 1.5rem 1.25rem 3.25rem !important;
        }
        .carousel-item h1,
        .carousel-item .display-5 {
            font-size: 1.55rem !important;
            line-height: 1.25;
        }
        .carousel-control-prev,
        .carousel-control-next {
            display: none !important;
        }
        .carousel-indicators {
            justify-content: center !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            margin-bottom: 0.75rem !important;
        }
    }

    .carousel-control-prev,
        .carousel-control-next {
            display: none !important;
    }   
    </style>
@endpush
<div class="container" id="katalog-film">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
        <div>
            <h2 class="fw-bold mb-1">Jadwal Tayang Film</h2>
            <p class="text-muted mb-0">Pilih film dan jadwal tayang favoritmu untuk memesan kursi.</p>
        </div>
    </div>

    <div class="row g-4">
        @forelse($showtimes as $showtime)
            @php
                $movie = $showtime->movie ?? \App\Models\Movie::find($showtime->movie_id);
                $studio = $showtime->studio ?? \App\Models\Studio::find($showtime->studio_id);
                $posterUrl = ($movie && $movie->poster_path)
                    ? (\Illuminate\Support\Str::startsWith($movie->poster_path, ['http://', 'https://'])? $movie->poster_path
                    : (file_exists(public_path($movie->poster_path))
                        ? asset($movie->poster_path)
                        : asset('storage/' . $movie->poster_path)))
                : 'https://placehold.co/400x600/0f172a/f59e0b?text=' . urlencode($movie->title ?? 'CineTix');
            @endphp

            <div class="col-sm-6 col-lg-4">
                <div class="card h-100 d-flex flex-column">
                    <div class="movie-poster-wrap" style="aspect-ratio: 16 / 10;">
                        <img src="{{ $posterUrl }}"
                            alt="{{ $movie->title ?? 'Poster Film' }}"
                            onerror="this.src='https://placehold.co/600x400/0f172a/f59e0b?text=CineTix'">
                        <span class="badge poster-badge text-warning rounded-pill px-3 py-2">
                            <i class="bi bi-building me-1"></i> {{ $studio->name ?? 'Studio 1' }}
                        </span>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center text-muted small mb-2">
                            <span><i class="bi bi-tag me-1"></i>{{ $movie->genre ?? 'Cinema' }}</span>
                            <span><i class="bi bi-stopwatch me-1"></i>{{ $movie->duration_minutes ?? 120 }} mnt</span>
                        </div>

                        <h5 class="card-title fw-bold mb-2">{{ $movie->title ?? 'Judul Film' }}</h5>

                        @if($movie && $movie->synopsis)
                            <p class="card-text text-muted small mb-3">
                                {{ \Illuminate\Support\Str::limit(strip_tags($movie->synopsis), 90) }}
                            </p>
                        @endif

                        @php
                            $now = \Carbon\Carbon::now();
                            $showStart = \Carbon\Carbon::parse($showtime->show_date . ' ' . $showtime->start_time);
                            $duration = $movie->duration_minutes ?? 120;
                            $showEnd = (clone $showStart)->addMinutes($duration);

                            $isLive = $now->between($showStart, $showEnd);
                            $isEnded = $now->greaterThan($showEnd);
                        @endphp

                        <div class="bg-light rounded-3 p-3 mb-3 small">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted"><i class="bi bi-calendar3 me-1"></i> Tanggal</span>
                                <span class="fw-semibold">{{ \Carbon\Carbon::parse($showtime->show_date)->translatedFormat('d M Y') }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted"><i class="bi bi-clock me-1"></i> Jam Tayang</span>
                                <span class="fw-semibold">{{ \Carbon\Carbon::parse($showtime->start_time)->format('H:i') }} WIB</span>
                            </div>
                        </div>

                        <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top">
                            <div>
                                <small class="text-muted d-block">Harga Tiket</small>
                                <span class="fs-5 fw-bold text-dark">Rp {{ number_format($showtime->price, 0, ',', '.') }}</span>
                            </div>
                            @if($isLive)
                                <span class="badge bg-danger text-white px-3 py-2 rounded-pill fw-bold animate-pulse">
                                    <i class="bi bi-record-fill me-1"></i> Sedang Tayang
                                </span>
                            @elseif($isEnded)
                                <span class="badge bg-secondary text-white px-3 py-2 rounded-pill fw-semibold">
                                    <i class="bi bi-check-circle-fill me-1"></i> Selesai Tayang
                                </span>
                            @else
                                <a href="{{ route('bookings.create', $showtime->id) }}" class="btn btn-gold rounded-pill px-4">
                                    Pilih Kursi <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border text-center py-5 rounded-4">
                    <i class="bi bi-film fs-1 text-muted d-block mb-2"></i>
                    <h5 class="fw-bold">Belum Ada Jadwal Tayang</h5>
                    <p class="text-muted mb-0">Silakan tambahkan jadwal film melalui Panel Admin.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection