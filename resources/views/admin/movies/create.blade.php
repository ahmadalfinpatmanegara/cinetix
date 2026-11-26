@extends('layouts.admin')

@section('title', 'Tambah Film Baru — Panel Admin CineTix')

@section('content')
<div class="container">
    {{-- Header Halaman --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge bg-dark text-warning px-3 py-2 rounded-pill mb-2">
                <i class="bi bi-camera-reels-fill me-1"></i> Manajemen Katalog
            </span>
            <h2 class="fw-bold mb-1">Tambah Film Baru</h2>
            <p class="text-muted small mb-0">Lengkapi detail film baru untuk ditampilkan pada katalog bioskop CineTix.</p>
        </div>

        <div>
            <a href="{{ route('admin.movies.index') }}" class="btn btn-outline-dark rounded-pill px-4">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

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

    <div class="card">
        <div class="card-header">
            <i class="bi bi-plus-circle text-warning me-2"></i> Formulir Katalog Film Baru
        </div>

        <div class="card-body p-4 p-md-5 bg-white">
            <form action="{{ route('admin.movies.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-4">
                    <div class="col-12">
                        <label for="title" class="form-label small fw-bold text-dark">
                            <i class="bi bi-film text-warning me-1"></i> Judul Film
                        </label>
                        <input type="text"
                               id="title"
                               name="title"
                               value="{{ old('title') }}"
                               class="form-control @error('title') is-invalid @enderror"
                               placeholder="Masukkan judul film"
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="genre" class="form-label small fw-bold text-dark">
                            <i class="bi bi-tag-fill text-warning me-1"></i> Genre
                        </label>
                        <input type="text"
                               id="genre"
                               name="genre"
                               value="{{ old('genre') }}"
                               class="form-control @error('genre') is-invalid @enderror"
                               placeholder="Contoh: Action, Sci-Fi"
                               required>
                        @error('genre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="duration_minutes" class="form-label small fw-bold text-dark">
                            <i class="bi bi-stopwatch text-warning me-1"></i> Durasi (Menit)
                        </label>
                        <div class="input-group">
                            <input type="number"
                                   id="duration_minutes"
                                   name="duration_minutes"
                                   min="1"
                                   value="{{ old('duration_minutes') }}"
                                   class="form-control @error('duration_minutes') is-invalid @enderror"
                                   placeholder="120"
                                   required>
                            <span class="input-group-text bg-light small text-muted">Menit</span>
                            @error('duration_minutes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label for="release_date" class="form-label small fw-bold text-dark">
                            <i class="bi bi-calendar-event text-warning me-1"></i> Tanggal Rilis
                        </label>
                        <input type="date"
                               id="release_date"
                               name="release_date"
                               value="{{ old('release_date') }}"
                               class="form-control @error('release_date') is-invalid @enderror"
                               required>
                        @error('release_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="poster" class="form-label small fw-bold text-dark">
                            <i class="bi bi-image text-warning me-1"></i> Poster Film
                        </label>
                        <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 p-3 bg-light rounded-4 border">
                            <img id="posterPreview"
                                 src="https://placehold.co/180x270/0f172a/f59e0b?text=Poster"
                                 alt="Preview Poster"
                                 class="rounded-3 shadow-sm object-fit-cover"
                                 style="width: 78px; height: 112px; background-color: #0f172a;">
                            <div class="flex-grow-1 w-100">
                                <input type="file"
                                       id="poster"
                                       name="poster"
                                       accept="image/*"
                                       class="form-control @error('poster') is-invalid @enderror">
                                <div class="form-text small text-muted mt-1">
                                    Unggah gambar poster film dengan rasio vertikal (2:3). Format: JPG, PNG, WEBP.
                                </div>
                                @error('poster')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="synopsis" class="form-label small fw-bold text-dark">
                            <i class="bi bi-file-text text-warning me-1"></i> Sinopsis Film
                        </label>
                        <textarea id="synopsis"
                                  name="synopsis"
                                  rows="5"
                                  class="form-control @error('synopsis') is-invalid @enderror"
                                  placeholder="Tulis ringkasan cerita film...">{{ old('synopsis') }}</textarea>
                        @error('synopsis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4 pt-4 border-top">
                    <a href="{{ route('admin.movies.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-gold rounded-pill px-4 shadow-sm">
                        <i class="bi bi-check-circle-fill me-1"></i> Simpan Film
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