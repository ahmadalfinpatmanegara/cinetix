@extends('layouts.admin')

@section('title', 'Edit Film: ' . $movie->title . ' — Panel Admin CineTix')

@section('content')
@php
    $posterUrl = $movie->poster_path
        ? (\Illuminate\Support\Str::startsWith($movie->poster_path, ['http://', 'https://'])
            ? $movie->poster_path
            : (file_exists(public_path($movie->poster_path))
                ? asset($movie->poster_path)
                : asset('storage/' . $movie->poster_path)))
        : 'https://placehold.co/180x270/0f172a/f59e0b?text=CineTix';

    $formattedReleaseDate = $movie->release_date
        ? \Carbon\Carbon::parse($movie->release_date)->format('Y-m-d')
        : '';
@endphp

<div class="container">
    {{-- Header Halaman --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge bg-dark text-warning px-3 py-2 rounded-pill mb-2">
                <i class="bi bi-camera-reels-fill me-1"></i> Manajemen Katalog
            </span>
            <h2 class="fw-bold mb-1">Edit Film: {{ $movie->title }}</h2>
            <p class="text-muted small mb-0">Perbarui informasi film, poster, durasi, tanggal rilis, dan sinopsis.</p>
        </div>

        <div>
            <a href="{{ route('admin.movies.index') }}" class="btn btn-outline-dark rounded-pill px-4">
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

    {{-- Card Form Edit Film --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-pencil-square text-warning me-2"></i> Formulir Perubahan Data Film</span>
            <span class="small text-secondary font-monospace">ID #{{ $movie->id }}</span>
        </div>

        <div class="card-body p-4 p-md-5 bg-white">
            <form action="{{ route('admin.movies.update', $movie->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    {{-- Judul Film --}}
                    <div class="col-12">
                        <label for="title" class="form-label small fw-bold text-dark">
                            <i class="bi bi-film text-warning me-1"></i> Judul Film
                        </label>
                        <input type="text"
                               id="title"
                               name="title"
                               value="{{ old('title', $movie->title) }}"
                               class="form-control @error('title') is-invalid @enderror"
                               placeholder="Masukkan judul film"
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Genre --}}
                    <div class="col-md-4">
                        <label for="genre" class="form-label small fw-bold text-dark">
                            <i class="bi bi-tag-fill text-warning me-1"></i> Genre
                        </label>
                        <input type="text"
                               id="genre"
                               name="genre"
                               value="{{ old('genre', $movie->genre) }}"
                               class="form-control @error('genre') is-invalid @enderror"
                               placeholder="Contoh: Horor, Misteri"
                               required>
                        @error('genre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Durasi --}}
                    <div class="col-md-4">
                        <label for="duration_minutes" class="form-label small fw-bold text-dark">
                            <i class="bi bi-stopwatch text-warning me-1"></i> Durasi (Menit)
                        </label>
                        <div class="input-group">
                            <input type="number"
                                   id="duration_minutes"
                                   name="duration_minutes"
                                   min="1"
                                   value="{{ old('duration_minutes', $movie->duration_minutes) }}"
                                   class="form-control @error('duration_minutes') is-invalid @enderror"
                                   placeholder="120"
                                   required>
                            <span class="input-group-text bg-light small text-muted">Menit</span>
                            @error('duration_minutes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Tanggal Rilis --}}
                    <div class="col-md-4">
                        <label for="release_date" class="form-label small fw-bold text-dark">
                            <i class="bi bi-calendar-event text-warning me-1"></i> Tanggal Rilis
                        </label>
                        <input type="date"
                               id="release_date"
                               name="release_date"
                               value="{{ old('release_date', $formattedReleaseDate) }}"
                               class="form-control @error('release_date') is-invalid @enderror"
                               required>
                        @error('release_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Poster Film --}}
                    <div class="col-12">
                        <label for="poster" class="form-label small fw-bold text-dark">
                            <i class="bi bi-image text-warning me-1"></i> Ganti Poster Film (Opsional)
                        </label>
                        <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 p-3 bg-light rounded-4 border">
                            <img id="posterPreview"
                                 src="{{ $posterUrl }}"
                                 alt="{{ $movie->title }}"
                                 class="rounded-3 shadow-sm object-fit-cover"
                                 style="width: 78px; height: 112px; background-color: #0f172a;">
                            <div class="flex-grow-1 w-100">
                                <input type="file"
                                       id="poster"
                                       name="poster"
                                       accept="image/*"
                                       class="form-control @error('poster') is-invalid @enderror">
                                <div class="form-text small text-muted mt-1">
                                    Biarkan kosong jika tidak ingin mengganti poster saat ini. Format: JPG, PNG, WEBP.
                                </div>
                                @error('poster')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Sinopsis Film --}}
                    <div class="col-12">
                        <label for="synopsis" class="form-label small fw-bold text-dark">
                            <i class="bi bi-file-text text-warning me-1"></i> Sinopsis Film
                        </label>
                        <textarea id="synopsis"
                                  name="synopsis"
                                  rows="5"
                                  class="form-control @error('synopsis') is-invalid @enderror"
                                  placeholder="Tulis ringkasan cerita film...">{{ old('synopsis', $movie->synopsis) }}</textarea>
                        @error('synopsis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4 pt-4 border-top">
                    <a href="{{ route('admin.movies.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-gold rounded-pill px-4 shadow-sm">
                        <i class="bi bi-check-circle-fill me-1"></i> Update Film
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
    if (document.querySelector('#synopsis')) {
        ClassicEditor.create(document.querySelector('#synopsis'), {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|', 'undo', 'redo']
        }).catch(error => console.error(error));
    }

    document.getElementById('poster')?.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            document.getElementById('posterPreview').src = URL.createObjectURL(file);
        }
    });
</script>
@endpush