@extends('layouts.admin')

@section('title', 'Kelola Film — Panel Admin CineTix')

@section('content')
<div class="container">
    {{-- Header Halaman & Aksi Utama --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge bg-dark text-warning px-3 py-2 rounded-pill mb-2">
                <i class="bi bi-camera-reels-fill me-1"></i> Manajemen Katalog
            </span>
            <h2 class="fw-bold mb-1">Daftar Film</h2>
            <p class="text-muted small mb-0">Kelola data film, poster, durasi, serta impor katalog melalui Excel.</p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ \Illuminate\Support\Facades\Route::has('admin.movies.template') ? route('admin.movies.template') : url('/admin/movies/template') }}"
            class="btn btn-outline-dark rounded-pill px-3">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Unduh Template Excel
            </a>
            <a href="{{ route('admin.movies.create') }}" class="btn btn-gold rounded-pill px-4 shadow-sm">
                <i class="bi bi-plus-circle-fill me-1"></i> Tambah Film Baru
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

    @if($errors->any())
        <div class="alert alert-danger mb-4">
            <ul class="mb-0 ps-3 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Bar Impor Excel --}}
    <div class="card mb-4">
        <div class="card-body p-3 p-md-4 bg-white">
            <form action="{{ \Illuminate\Support\Facades\Route::has('admin.movies.import') ? route('admin.movies.import') : url('/admin/movies/import') }}"
                method="POST"
                enctype="multipart/form-data"
                class="row g-2 align-items-center">
                @csrf
                <div class="col-md-4">
                    <div class="fw-bold text-dark small">
                        <i class="bi bi-upload text-warning me-1"></i> Impor Data Film Massal
                    </div>
                    <div class="text-muted" style="font-size: 0.78rem;">Unggah file Excel atau CSV sesuai format template CineTix.</div>
                </div>
                <div class="col-md-5">
                    <input type="file" name="file" class="form-control form-control-sm" accept=".xlsx,.xls,.csv" required>
                </div>
                <div class="col-md-3 d-grid">
                    <button type="submit" class="btn btn-dark btn-sm py-2">
                        <i class="bi bi-file-earmark-arrow-up text-warning me-1"></i> Impor Excel
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Daftar Film --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-film text-warning me-2"></i> Katalog Film Terdaftar</span>
            <span class="badge bg-warning text-dark rounded-pill px-3">Total: {{ $movies->count() }} Film</span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th style="width: 80px;">Poster</th>
                        <th>Judul Film</th>
                        <th>Genre</th>
                        <th>Durasi</th>
                        <th>Tanggal Rilis</th>
                        <th class="text-end" style="width: 210px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movies as $movie)
                        @php
                            $posterUrl = $movie->poster_path
                                ? (\Illuminate\Support\Str::startsWith($movie->poster_path, ['http://', 'https://'])
                                    ? $movie->poster_path
                                    : (file_exists(public_path($movie->poster_path))
                                        ? asset($movie->poster_path)
                                        : asset('storage/' . $movie->poster_path)))
                                : 'https://placehold.co/96x136/0f172a/f59e0b?text=CineTix';
                        @endphp
                        <tr>
                            <td>
                                <img src="{{ $posterUrl }}" alt="{{ $movie->title }}">
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $movie->title }}</div>
                                <div class="text-muted small">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($movie->synopsis ?? '-'), 75) }}
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-dark text-warning border border-warning border-opacity-25 px-3 py-2 rounded-pill">
                                    {{ $movie->genre ?? '-' }}
                                </span>
                            </td>
                            <td class="fw-medium text-nowrap">
                                <i class="bi bi-stopwatch text-muted me-1"></i>{{ $movie->duration_minutes ?? '-' }} menit
                            </td>
                            <td class="text-nowrap text-muted">
                                {{ $movie->release_date ? \Carbon\Carbon::parse($movie->release_date)->translatedFormat('d M Y') : '-' }}
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.movies.show', $movie->id) }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                <a href="{{ route('admin.movies.edit', $movie->id) }}" class="btn btn-gold btn-sm">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ route('admin.movies.destroy', $movie->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus film {{ addslashes($movie->title) }}?')">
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
                                <i class="bi bi-film fs-2 d-block mb-2 text-warning"></i>
                                Belum ada data film yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($movies, 'links') && $movies->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $movies->links() }}
            </div>
        @endif
    </div>
</div>
@endsection