@extends('layouts.admin')

@section('title', 'Tambah Jadwal Tayang — Panel Admin CineTix')

@section('content')
@php
    $movieList = $movies ?? \App\Models\Movie::orderBy('title')->get();
    $studioList = $studios ?? \App\Models\Studio::orderBy('name')->get();
@endphp

<div class="container">
    {{-- Header Halaman --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge bg-dark text-warning px-3 py-2 rounded-pill mb-2">
                <i class="bi bi-calendar2-plus-fill me-1"></i> Penjadwalan Studio
            </span>
            <h2 class="fw-bold mb-1">Tambah Jadwal Tayang</h2>
            <p class="text-muted small mb-0">Buat jadwal pemutaran film baru lengkap dengan pilihan studio dan harga tiket.</p>
        </div>

        <div>
            <a href="{{ route('admin.showtimes.index') }}" class="btn btn-outline-dark rounded-pill px-4">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    {{-- Notifikasi Error Validasi --}}
    @if($errors->any())
        <div class="alert alert-danger mb-4">
            <div class="fw-bold small mb-1">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> Periksa kembali isian form:
            </div>
            <ul class="mb-0 ps-3 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Card Form Tambah Jadwal --}}
    <div class="card">
        <div class="card-header">
            <i class="bi bi-plus-circle text-warning me-2"></i> Formulir Jadwal Baru
        </div>

        <div class="card-body p-4 p-md-5 bg-white">
            <form action="{{ route('admin.showtimes.store') }}" method="POST">
                @csrf

                <div class="row g-4">
                    {{-- Pilih Film --}}
                    <div class="col-md-6">
                        <label for="movie_id" class="form-label small fw-bold text-dark">
                            <i class="bi bi-film text-warning me-1"></i> Pilih Film
                        </label>
                        <select id="movie_id"
                                name="movie_id"
                                class="form-select @error('movie_id') is-invalid @enderror"
                                required>
                            <option value="">-- Pilih Film --</option>
                            @foreach($movieList as $movie)
                                <option value="{{ $movie->id }}" {{ old('movie_id') == $movie->id ? 'selected' : '' }}>
                                    {{ $movie->title }} ({{ $movie->duration_minutes ?? '-' }} mnt)
                                </option>
                            @endforeach
                        </select>
                        @error('movie_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Pilih Studio --}}
                    <div class="col-md-6">
                        <label for="studio_id" class="form-label small fw-bold text-dark">
                            <i class="bi bi-building text-warning me-1"></i> Pilih Studio
                        </label>
                        <select id="studio_id"
                                name="studio_id"
                                class="form-select @error('studio_id') is-invalid @enderror"
                                required>
                            <option value="">-- Pilih Studio --</option>
                            @foreach($studioList as $studio)
                                <option value="{{ $studio->id }}" {{ old('studio_id') == $studio->id ? 'selected' : '' }}>
                                    {{ $studio->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('studio_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tanggal Tayang --}}
                    <div class="col-md-4">
                        <label for="show_date" class="form-label small fw-bold text-dark">
                            <i class="bi bi-calendar-event text-warning me-1"></i> Tanggal Tayang
                        </label>
                        <input type="date"
                            id="show_date"
                            name="show_date"
                            value="{{ old('show_date', date('Y-m-d')) }}"
                            class="form-control @error('show_date') is-invalid @enderror"
                            required>
                        @error('show_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Jam Mulai --}}
                    <div class="col-md-4">
                        <label for="start_time" class="form-label small fw-bold text-dark">
                            <i class="bi bi-clock text-warning me-1"></i> Jam Mulai
                        </label>
                        <input type="time"
                            id="start_time"
                            name="start_time"
                            value="{{ old('start_time') }}"
                            class="form-control @error('start_time') is-invalid @enderror"
                            required>
                        @error('start_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Harga Tiket --}}
                    <div class="col-md-4">
                        <label for="price" class="form-label small fw-bold text-dark">
                            <i class="bi bi-tag-fill text-warning me-1"></i> Harga Tiket
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-bold text-muted">Rp</span>
                            <input type="number"
                                id="price"
                                name="price"
                                min="0"
                                step="1000"
                                value="{{ old('price', 50000) }}"
                                class="form-control @error('price') is-invalid @enderror"
                                placeholder="50000"
                                required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4 pt-4 border-top">
                    <a href="{{ route('admin.showtimes.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-gold rounded-pill px-4 shadow-sm">
                        <i class="bi bi-check-circle-fill me-1"></i> Simpan Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection