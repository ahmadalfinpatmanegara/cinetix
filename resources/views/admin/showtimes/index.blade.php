@extends('layouts.admin')

@section('title', 'Kelola Jadwal Tayang — Panel Admin CineTix')

@section('content')
<div class="container">
    {{-- Header Halaman & Aksi Utama --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge bg-dark text-warning px-3 py-2 rounded-pill mb-2">
                <i class="bi bi-calendar2-week-fill me-1"></i> Penjadwalan Studio
            </span>
            <h2 class="fw-bold mb-1">Jadwal Tayang Film</h2>
            <p class="text-muted small mb-0">Atur jadwal pemutaran film, pembagian studio, serta harga tiket penonton.</p>
        </div>

        <div>
            <a href="{{ route('admin.showtimes.create') }}" class="btn btn-gold rounded-pill px-4 shadow-sm">
                <i class="bi bi-plus-circle-fill me-1"></i> Tambah Jadwal Tayang
            </a>
        </div>
    </div>

    {{-- Notifikasi Sukses / Error --}}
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

    {{-- Tabel Daftar Jadwal Tayang --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-clock-history text-warning me-2"></i> Daftar Jadwal Aktif</span>
            <span class="badge bg-warning text-dark rounded-pill px-3">Total: {{ $showtimes->count() }} Jadwal</span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Film</th>
                        <th>Studio</th>
                        <th>Tanggal Tayang</th>
                        <th>Jam Mulai</th>
                        <th>Harga Tiket</th>
                        <th class="text-end" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($showtimes as $showtime)
                        @php
                            $movie = $showtime->movie;
                            $studio = $showtime->studio;
                            $posterUrl = ($movie && $movie->poster_path)
                                ? (\Illuminate\Support\Str::startsWith($movie->poster_path, ['http://', 'https://'])
                                    ? $movie->poster_path
                                    : (file_exists(public_path($movie->poster_path))
                                        ? asset($movie->poster_path)
                                        : asset('storage/' . $movie->poster_path)))
                                : 'https://placehold.co/96x136/0f172a/f59e0b?text=CineTix';
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $posterUrl }}" alt="{{ $movie->title ?? 'Poster' }}" style="width: 42px; height: 60px;">
                                    <div>
                                        <div class="fw-bold text-dark">{{ $movie->title ?? '-' }}</div>
                                        <div class="text-muted small">{{ $movie->genre ?? 'Cinema' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-dark text-warning border border-warning border-opacity-25 px-3 py-2 rounded-pill">
                                    <i class="bi bi-building me-1"></i> {{ $studio->name ?? '-' }}
                                </span>
                            </td>
                            <td class="text-nowrap text-muted">
                                <i class="bi bi-calendar3 text-warning me-1"></i>
                                {{ \Carbon\Carbon::parse($showtime->show_date)->translatedFormat('d M Y') }}
                            </td>
                            <td class="text-nowrap fw-semibold text-dark">
                                <i class="bi bi-clock text-warning me-1"></i>
                                {{ \Carbon\Carbon::parse($showtime->start_time)->format('H:i') }} WIB
                            </td>
                            <td class="text-nowrap fw-bold text-dark">
                                Rp {{ number_format($showtime->price, 0, ',', '.') }}
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.showtimes.edit', $showtime->id) }}" class="btn btn-gold btn-sm">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ route('admin.showtimes.destroy', $showtime->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus jadwal tayang {{ addslashes($movie->title ?? 'ini') }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-calendar-x fs-2 d-block mb-2 text-warning"></i>
                                Belum ada jadwal tayang yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($showtimes, 'links') && $showtimes->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $showtimes->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection