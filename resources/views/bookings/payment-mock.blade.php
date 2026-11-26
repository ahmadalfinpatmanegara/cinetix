@extends('layouts.app')

@section('title', 'Portal Pembayaran - CineTix')

@section('content')
@php
    $items = $batchBookings ?? collect([$booking]);
    $first = $items->first() ?? $booking;
    $movie = $first->showtime?->movie;
    $studio = $first->showtime?->studio;
    $seatList = $items->map(fn ($b) => $b->seat?->seat_code ?? '-')->implode(', ');
    $codeList = $items->pluck('booking_code')->implode(', ');
    $batchIds = $items->pluck('id')->implode(',');
    $totalAmount = $items->sum(fn ($b) => $b->total_price ?? ($b->showtime?->price ?? 0));
    $vaNumber = '8808' . str_pad((string) $first->id, 10, '0', STR_PAD_LEFT);
    $hasPending = $items->contains(fn ($b) => strtolower($b->status ?? 'pending') === 'pending');

    $deadline = $expiresAt ?? $first->created_at->copy()->addMinutes(10);
    $remainingSeconds = $hasPending ? max(0, (int) now()->diffInSeconds($deadline, false)) : 0;
@endphp

<div class="container py-4 py-md-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            @if(session('info'))
                <div class="alert alert-info rounded-3 small mb-3">
                    <i class="bi bi-info-circle-fill me-1"></i> {{ session('info') }}
                </div>
            @endif

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="bg-dark text-white p-4 border-bottom border-warning border-3">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                        <div>
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-1 mb-2 fw-semibold">
                                <i class="bi bi-credit-card-2-front-fill me-1"></i> Portal Pembayaran
                            </span>
                            <h4 class="fw-bold mb-0">Selesaikan Pembayaran Tiket</h4>
                        </div>
                        <div class="text-md-end">
                            <div class="small text-secondary">Kode Booking</div>
                            <div class="fw-bold text-warning font-monospace small">{{ $codeList }}</div>
                            <span class="badge {{ $hasPending ? 'bg-warning text-dark' : 'bg-success' }} mt-1">
                                {{ $hasPending ? 'PENDING' : 'PAID' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4 p-md-5 bg-white">
                    @if($hasPending)
                        <div class="d-flex justify-content-between align-items-center bg-dark text-white rounded-3 px-3 py-2 mb-3 border border-warning border-opacity-50">
                            <span class="small">
                                <i class="bi bi-hourglass-split text-warning me-1"></i> Selesaikan pembayaran sebelum:
                            </span>
                            <span id="countdownTimer" class="fw-bold text-warning font-monospace fs-5">
                                {{ str_pad((string) floor($remainingSeconds / 60), 2, '0', STR_PAD_LEFT) }}:{{ str_pad((string) ($remainingSeconds % 60), 2, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>
                    @endif

                    <div class="alert alert-warning bg-opacity-10 border-warning border-opacity-25 small text-dark mb-4">
                        <i class="bi bi-exclamation-circle-fill text-warning me-1"></i>
                        <strong>Portal Pembayaran:</strong> Pilih metode di bawah lalu klik konfirmasi untuk mengubah status tiket menjadi <strong>PAID</strong>.
                    </div>

                    <div class="bg-light rounded-3 p-3 p-md-4 border mb-4">
                        <div class="fw-bold text-dark fs-6 mb-1">{{ $movie->title ?? 'Film CineTix' }}</div>
                        <div class="text-muted small mb-3">
                            {{ $studio->name ?? 'Studio' }} •
                            {{ $first->showtime?->show_date ? \Carbon\Carbon::parse($first->showtime->show_date)->translatedFormat('d M Y') : '-' }}
                            ({{ $first->showtime?->start_time ? \Carbon\Carbon::parse($first->showtime->start_time)->format('H:i') : '-' }} WIB)
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top small">
                            <span>Kursi ({{ $items->count() }}): <strong class="text-dark">{{ $seatList }}</strong></span>
                            <span>Total Tagihan: <strong class="text-dark fs-6">Rp {{ number_format($totalAmount, 0, ',', '.') }}</strong></span>
                        </div>
                    </div>

                    <form action="{{ route('bookings.pay.process', $first->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="batch_ids" value="{{ $batchIds }}">

                        <div class="mb-3">
                            <label for="paymentMethodSelect" class="form-label fw-bold small text-dark">
                                Pilih Metode Pembayaran
                            </label>
                            <select name="payment_method" id="paymentMethodSelect" class="form-select" required>
                                <option value="QRIS Instan">QRIS Instan (Scan & Bayar)</option>
                                <option value="Virtual Account Bank">Virtual Account Bank</option>
                                <option value="E-Wallet GoPay/OVO/DANA">E-Wallet (GoPay / OVO / DANA)</option>
                            </select>
                        </div>

                        <div id="paymentInstructionBox" class="p-3 rounded-3 border bg-light small text-muted mb-4">
                            Gunakan kode referensi <strong class="text-dark font-monospace">{{ $first->booking_code }}</strong> pada pembayaran QRIS, lalu klik <strong>Konfirmasi Pembayaran</strong>.
                        </div>

                        <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 pt-2">
                            <a href="{{ route('bookings.my') }}" class="btn btn-outline-secondary rounded-pill px-4">
                                Bayar Nanti
                            </a>
                            @if($hasPending)
                                <button type="submit" class="btn btn-warning fw-semibold rounded-pill px-4">
                                    <i class="bi bi-check-circle-fill me-1"></i> Konfirmasi Pembayaran
                                </button>
                                <button type="submit" formaction="{{ route('bookings.cancel', $first->id) }}"
                                class="btn btn-outline-danger rounded-pill px-4"
                                onclick="return confirm('Batalkan pesanan tiket ini?')"> Batalkan Pesanan
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Ubah instruksi pembayaran sesuai metode yang dipilih
        const methodSelect = document.getElementById('paymentMethodSelect');
        if (methodSelect) {
            methodSelect.addEventListener('change', function () {
                const box = document.getElementById('paymentInstructionBox');
                const val = this.value;
                if (!box) return;

                if (val.includes('Virtual Account')) {
                    box.innerHTML = 'Transfer ke nomor Virtual Account <strong class="text-dark font-monospace">{{ $vaNumber }}</strong>, lalu klik <strong>Konfirmasi Pembayaran</strong>.';
                } else if (val.includes('E-Wallet')) {
                    box.innerHTML = 'Setujui notifikasi tagihan untuk kode <strong class="text-dark font-monospace">{{ $first->booking_code }}</strong>, lalu klik <strong>Konfirmasi Pembayaran</strong>.';
                } else {
                    box.innerHTML = 'Gunakan kode referensi <strong class="text-dark font-monospace">{{ $first->booking_code }}</strong> pada pembayaran QRIS, lalu klik <strong>Konfirmasi Pembayaran</strong>.';
                }
            });
        }

        // Hitung mundur waktu pembayaran
        const timerEl = document.getElementById('countdownTimer');
        let remaining = {{ $remainingSeconds }};

        if (timerEl && {{ $hasPending ? 'true' : 'false' }}) {
            const updateTimer = () => {
                if (remaining <= 0) {
                    timerEl.textContent = '00:00';
                    window.location.reload();
                    return false;
                }

                const mins = Math.floor(remaining / 60);
                const secs = remaining % 60;
                timerEl.textContent = String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
                return true;
            };

            if (updateTimer()) {
                const countdownInterval = setInterval(() => {
                    remaining -= 1;
                    if (!updateTimer()) {
                        clearInterval(countdownInterval);
                    }
                }, 1000);
            }
        }
    });
</script>
@endsection