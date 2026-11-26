@extends('layouts.app')

@section('title', 'Pilih Kursi — ' . ($showtime->movie->title ?? 'CineTix'))

@push('styles')
<style>
    /* Efek Layar Bioskop Melengkung */
    .cinema-screen-wrap {
        perspective: 400px;
        margin-bottom: 2.75rem;
    }
    .cinema-screen {
        height: 36px;
        width: 82%;
        margin: 0 auto;
        background: linear-gradient(180deg, #f59e0b 0%, rgba(245, 158, 11, 0.2) 100%);
        border-top: 4px solid #fbbf24;
        border-radius: 50% 50% 0 0 / 18px 18px 0 0;
        box-shadow: 0 18px 32px -6px rgba(245, 158, 11, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.25em;
        color: #0f172a;
    }

    /* Desain Kursi Bioskop */
    .seat-checkbox {
        display: none;
    }
    .seat-box {
        width: 40px;
        height: 38px;
        border-radius: 10px 10px 5px 5px;
        border: 2px solid #cbd5e1;
        border-bottom-width: 4px;
        background-color: #ffffff;
        color: #1e293b;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        user-select: none;
        transition: all 0.18s ease;
    }
    .seat-box:hover {
        border-color: #f59e0b;
        background-color: #fffbeb;
        transform: scale(1.06);
    }
    /* Status Dipilih */
    .seat-checkbox:checked + .seat-box {
        background-color: #f59e0b;
        border-color: #d97706;
        color: #0f172a;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.45);
        transform: scale(1.06);
    }
    /* Status Terisi / Sold */
    .seat-box.occupied {
        background-color: #e2e8f0;
        border-color: #cbd5e1;
        color: #94a3b8;
        cursor: not-allowed;
        transform: none;
    }
    .seat-box.occupied:hover {
        border-color: #cbd5e1;
        background-color: #e2e8f0;
        transform: none;
    }
    .row-label {
        width: 24px;
        font-weight: 800;
        font-size: 0.85rem;
        color: #64748b;
        text-align: center;
    }
    .aisle-gap {
        width: 22px;
    }
    @media (max-width: 576px) {
        .seat-box {
            width: 32px;
            height: 32px;
            font-size: 0.68rem;
        }
        .aisle-gap {
            width: 12px;
        }
    }

    @media (max-width: 575.98px) {
        .cinema-screen {
            width: 94%;
            font-size: 0.72rem;
            letter-spacing: 3px;
        }
        .cinema-screen-wrap {
            margin-bottom: 1.75rem;
        }
        .seat-box {
            width: 29px;
            height: 29px;
            font-size: 0.7rem;
            border-radius: 0.45rem;
        }
        .card-body .d-flex.gap-2 {
            gap: 0.28rem !important;
        }
        .card-body .ms-3,
        .card-body .me-3 {
            margin-left: 0.45rem !important;
            margin-right: 0.45rem !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $movie = $showtime->movie;
    $studio = $showtime->studio;

    $allSeats = $seats ?? $studio?->seats ?? \App\Models\Seat::where('studio_id', $showtime->studio_id)->get();
    $occupiedIds = $bookedSeatIds ?? $bookedSeats ?? \App\Models\Booking::where('showtime_id', $showtime->id)
        ->where('status', '!=', 'cancelled')
        ->pluck('seat_id')
        ->toArray();

    $groupedSeats = $allSeats->groupBy(function ($seat) {
        $label = $seat->seat_code ?? $seat->seat_number ?? $seat->name ?? 'A1';
        return $seat->row ?? strtoupper(substr($label, 0, 1));
    });

    $posterUrl = ($movie && $movie->poster_path)
        ? (\Illuminate\Support\Str::startsWith($movie->poster_path, ['http://', 'https://'])
            ? $movie->poster_path
            : (file_exists(public_path($movie->poster_path))
                ? asset($movie->poster_path)
                : asset('storage/' . $movie->poster_path)))
        : 'https://placehold.co/300x450/0f172a/f59e0b?text=CineTix';
@endphp

<div class="container">
    {{-- Tombol Kembali & Breadcrumb Ringkas --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ route('home') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Jadwal
        </a>
        <span class="badge bg-dark text-warning px-3 py-2 rounded-pill">
            <i class="bi bi-building me-1"></i> {{ $studio->name ?? 'Studio 1' }}
        </span>
    </div>

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('bookings.store', $showtime->id) }}" method="POST" id="booking-form">
        @csrf
        <input type="hidden" name="showtime_id" value="{{ $showtime->id }}">

        <div class="row g-4 align-items-start">
            {{-- Kolom Kiri: Denah Kursi Auditorium --}}
            <div class="col-lg-8">
                <div class="card border-0 rounded-4 shadow-sm overflow-hidden">
                    <div class="card-header bg-dark text-white py-3 px-4 border-bottom border-warning border-opacity-25 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold mb-0">Pilih Kursi Studio</h5>
                            <small class="text-secondary">Klik kursi yang tersedia untuk menambahkan ke pesanan</small>
                        </div>
                        <i class="bi bi-grid-3x3-gap-fill text-warning fs-4"></i>
                    </div>

                    <div class="card-body p-4 p-md-5 bg-white">
                        {{-- Layar Bioskop --}}
                        <div class="cinema-screen-wrap text-center">
                            <div class="cinema-screen">LAYAR BIOSKOP</div>
                        </div>

                        {{-- Grid Kursi --}}
                        <div class="d-flex flex-column align-items-center gap-2 overflow-x-auto pt-2 pb-2">
                            @foreach($groupedSeats as $rowLetter => $rowSeats)
                                <div class="d-flex align-items-center gap-1 gap-sm-2">
                                    <span class="row-label">{{ $rowLetter }}</span>

                                    @foreach($rowSeats->values() as $idx => $seat)
                                        @php
                                            $seatCode = $seat->seat_code ?? $seat->seat_number ?? $seat->name ?? ($rowLetter . ($idx + 1));
                                            $isOccupied = in_array($seat->id, $occupiedIds);
                                        @endphp

                                        {{-- Lorong Tengah setelah kursi ke-4 --}}
                                        @if($idx === 4)
                                            <div class="aisle-gap"></div>
                                        @endif

                                        @if($isOccupied)
                                            <span class="seat-box occupied" title="Kursi {{ $seatCode }} sudah terisi">
                                                {{ $seatCode }}
                                            </span>
                                        @else
                                            <label class="mb-0">
                                                <input type="checkbox"
                                                    name="seat_ids[]"
                                                    value="{{ $seat->id }}"
                                                    class="seat-checkbox"
                                                    data-code="{{ $seatCode }}"
                                                    data-price="{{ $showtime->price }}">
                                                <span class="seat-box" title="Pilih kursi {{ $seatCode }}">
                                                    {{ $seatCode }}
                                                </span>
                                            </label>
                                        @endif
                                    @endforeach

                                    <span class="row-label">{{ $rowLetter }}</span>
                                </div>
                            @endforeach
                        </div>

                        {{-- Keterangan Warna Kursi --}}
                        <div class="d-flex flex-wrap justify-content-center gap-4 mt-4 pt-4 border-top small text-muted">
                            <div class="d-flex align-items-center gap-2">
                                <span class="seat-box" style="width: 24px; height: 24px; font-size: 0; pointer-events: none;"></span>
                                <span>Tersedia</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="seat-box" style="width: 24px; height: 24px; font-size: 0; background-color: #f59e0b; border-color: #d97706; pointer-events: none;"></span>
                                <span class="fw-semibold text-dark">Dipilih</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="seat-box occupied" style="width: 24px; height: 24px; font-size: 0;"></span>
                                <span>Sudah Terisi</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Ringkasan Tiket --}}
            <div class="col-lg-4">
                <div class="card border-0 rounded-4 shadow-sm overflow-hidden">
                    <div class="card-body p-4">
                        <div class="d-flex gap-3 pb-3 mb-3 border-bottom">
                            <img src="{{ $posterUrl }}"
                                alt="{{ $movie->title ?? 'Poster' }}"
                                class="rounded-3 object-fit-cover flex-shrink-0"
                                style="width: 72px; height: 105px;"
                                onerror="this.src='https://placehold.co/300x450/0f172a/f59e0b?text=CineTix'">
                            <div>
                                <span class="badge bg-warning bg-opacity-25 text-dark fw-semibold mb-1">
                                    {{ $movie->genre ?? 'Cinema' }}
                                </span>
                                <h6 class="fw-bold mb-1">{{ $movie->title ?? 'Judul Film' }}</h6>
                                <div class="small text-muted">
                                    <div><i class="bi bi-building me-1"></i>{{ $studio->name ?? 'Studio 1' }}</div>
                                    <div><i class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse($showtime->show_date)->translatedFormat('d M Y') }}</div>
                                    <div><i class="bi bi-clock me-1"></i>{{ \Carbon\Carbon::parse($showtime->start_time)->format('H:i') }} WIB</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="small text-muted mb-2">Kursi Dipilih:</div>
                            <div id="selected-seats-display" class="d-flex flex-wrap gap-1 min-h-25">
                                <span class="text-muted small fst-italic">Belum ada kursi dipilih</span>
                            </div>
                        </div>

                        <div class="bg-light rounded-3 p-3 mb-4 small">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Harga Tiket</span>
                                <span class="fw-semibold">Rp {{ number_format($showtime->price, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 pb-2 border-bottom">
                                <span class="text-muted">Jumlah Kursi</span>
                                <span class="fw-semibold" id="seat-count">0 Kursi</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-dark">Total Bayar</span>
                                <span class="fs-5 fw-bold text-dark" id="total-price">Rp 0</span>
                            </div>
                        </div>

                        <button type="submit" id="submit-booking-btn" class="btn btn-gold w-100 py-2 rounded-pill shadow-sm" disabled>
                            <i class="bi bi-check-circle-fill me-1"></i> Konfirmasi Booking
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkboxes = document.querySelectorAll('.seat-checkbox');
        const seatsDisplay = document.getElementById('selected-seats-display');
        const seatCountEl = document.getElementById('seat-count');
        const totalPriceEl = document.getElementById('total-price');
        const submitBtn = document.getElementById('submit-booking-btn');

        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }

        function updateSummary() {
            const checked = Array.from(checkboxes).filter(cb => cb.checked);
            let total = 0;

            if (checked.length === 0) {
                seatsDisplay.innerHTML = '<span class="text-muted small fst-italic">Belum ada kursi dipilih</span>';
                submitBtn.disabled = true;
            } else {
                seatsDisplay.innerHTML = checked.map(cb => {
                    total += parseInt(cb.dataset.price || 0, 10);
                    return `<span class="badge bg-dark text-warning px-2 py-1 rounded-2">${cb.dataset.code}</span>`;
                }).join('');
                submitBtn.disabled = false;
            }

            seatCountEl.textContent = checked.length + ' Kursi';
            totalPriceEl.textContent = formatRupiah(total);
        }

        checkboxes.forEach(cb => cb.addEventListener('change', updateSummary));
    });
</script>
@endpush