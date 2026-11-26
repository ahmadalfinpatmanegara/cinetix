@extends('layouts.admin')

@section('title', $movie->title . ' — Detail Film Admin')

@section('content')
@php
    $posterUrl = $movie->poster_path
        ? (\Illuminate\Support\Str::startsWith($movie->poster_path, ['http://', 'https://'])
            ? $movie->poster_path
            : (file_exists(public_path($movie->poster_path))
                ? asset($movie->poster_path)
                : asset('storage/' . $movie->poster_path)))
        : 'https://placehold.co/300x450/0f172a/f59e0b?text=CineTix';
@endphp

<div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge bg-dark text-warning px-3 py-2 rounded-pill mb-2">
                <i class="bi bi-info-circle-fill me-1"></i> Informasi Film
            </span>
            <h2 class="fw-bold mb-0">Detail Film</h2>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.movies.index') }}" class="btn btn-outline-dark rounded-pill px-4">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <a href="{{ route('admin.movies.edit', $movie->id) }}" class="btn btn-gold rounded-pill px-4 shadow-sm">
                <i class="bi bi-pencil-square me-1"></i> Edit Film
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-film text-warning me-2"></i> Preview Katalog</span>
            <span class="small text-secondary font-monospace">ID #{{ $movie->id }}</span>
        </div>

        <div class="card-body p-4 p-md-5 bg-white">
            <div class="row g-4 align-items-start">
                <div class="col-md-4 col-lg-3 text-center text-md-start">
                    <img src="{{ $posterUrl }}"
                         alt="{{ $movie->title }}"
                         class="w-100 rounded-4 shadow-sm object-fit-cover"
                         style="max-width: 240px; aspect-ratio: 2 / 3;">
                </div>

                <div class="col-md-8 col-lg-9">
                    <h3 class="fw-bold text-dark mb-1">{{ $movie->title }}</h3>

                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <span class="badge bg-dark text-warning border border-warning border-opacity-25 px-3 py-2 rounded-pill">
                            <i class="bi bi-tag-fill me-1"></i> {{ $movie->genre ?? '-' }}
                        </span>
                        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                            <i class="bi bi-stopwatch text-warning me-1"></i> {{ $movie->duration_minutes ?? '-' }} Menit
                        </span>
                        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                            <i class="bi bi-calendar-event text-warning me-1"></i>
                            Rilis: {{ $movie->release_date ? \Carbon\Carbon::parse($movie->release_date)->translatedFormat('d M Y') : '-' }}
                        </span>
                    </div>

                    <div class="bg-light rounded-4 p-3 p-md-4 border">
                        <div class="small fw-bold text-uppercase text-muted mb-2" style="letter-spacing: 0.05em;">
                            Sinopsis Film
                        </div>
                        <div class="text-dark mb-0" style="line-height: 1.7;">
                            {!! $movie->synopsis ?: 'Belum ada sinopsis untuk film ini.' !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection