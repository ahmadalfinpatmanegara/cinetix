@extends('layouts.app')

@section('title', 'Masuk — CineTix')

@push('styles')
<style>
    .auth-card {
        border: none;
        border-radius: 1.25rem;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.12);
        overflow: hidden;
    }
    .auth-card:hover {
        transform: none;
    }
    .auth-side-banner {
        position: relative;
        background: radial-gradient(circle at top right, rgba(245, 158, 11, 0.25), transparent 55%),
                    linear-gradient(160deg, #0f172a 0%, #1e293b 100%);
        color: #ffffff;
        overflow: hidden;
    }
    .auth-side-bg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.18;
        filter: blur(6px);
        transform: scale(1.08);
    }
    .auth-input-group .input-group-text {
        background-color: #f8fafc;
        border-color: #e2e8f0;
        color: #64748b;
    }
    .auth-input-group .form-control {
        background-color: #f8fafc;
        border-color: #e2e8f0;
        padding: 0.65rem 0.9rem;
    }
    .auth-input-group .form-control:focus {
        background-color: #ffffff;
        border-color: #f59e0b;
        box-shadow: 0 0 0 0.2rem rgba(245, 158, 11, 0.2);
    }
    .auth-input-group:focus-within .input-group-text {
        border-color: #f59e0b;
        color: #d97706;
        background-color: #ffffff;
    }
    .form-check-input:checked {
        background-color: #f59e0b;
        border-color: #d97706;
    }
    .auth-link {
        color: #d97706;
        font-weight: 700;
        text-decoration: none;
    }
    .auth-link:hover {
        color: #b45309;
        text-decoration: underline;
    }
</style>
@endpush

@section('content')
@php
    $bgMovie = \App\Models\Movie::first();
    $bgPoster = ($bgMovie && $bgMovie->poster_path)
        ? (\Illuminate\Support\Str::startsWith($bgMovie->poster_path, ['http://', 'https://'])
            ? $bgMovie->poster_path
            : (file_exists(public_path($bgMovie->poster_path))
                ? asset($bgMovie->poster_path)
                : asset('storage/' . $bgMovie->poster_path)))
        : null;
@endphp

<div class="container py-3 py-md-4">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <div class="card auth-card">
                <div class="row g-0">
                    {{-- Panel Kiri: Branding Bioskop --}}
                    <div class="col-lg-5 d-none d-lg-flex flex-column justify-content-between p-4 p-xl-5 auth-side-banner">
                        @if($bgPoster)
                            <img src="{{ $bgPoster }}" alt="" class="auth-side-bg" aria-hidden="true">
                        @endif

                        <div class="position-relative z-1">
                            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 border border-light border-opacity-10 small mb-4">
                                <i class="bi bi-stars text-warning"></i>
                                <span>Cinema Experience 2026</span>
                            </div>
                            <h3 class="fw-bold mb-3" style="line-height: 1.3;">
                                Amankan Kursi Terbaikmu Tanpa Antre.
                            </h3>
                            <p class="small text-light opacity-75 mb-0">
                                Masuk ke akun CineTix untuk memilih kursi favorit, mengelola jadwal nonton, dan mengunduh E-Ticket QR Code secara instan.
                            </p>
                        </div>
                    </div>

                    {{-- Panel Kanan: Form Login --}}
                    <div class="col-lg-7 p-4 p-sm-5 bg-white">
                        <div class="mb-4">
                            <span class="badge bg-dark text-warning px-3 py-2 rounded-pill mb-2">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Akses Penonton
                            </span>
                            <h3 class="fw-bold mb-1">Masuk ke Cine<span class="brand-accent">Tix</span></h3>
                            <p class="text-muted small mb-0">Silakan masukkan email dan kata sandi akunmu.</p>
                        </div>

                        @if(session('status'))
                            <div class="alert alert-success border-0 rounded-3 small d-flex align-items-center gap-2 mb-3">
                                <i class="bi bi-check-circle-fill"></i>
                                <div>{{ session('status') }}</div>
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="alert alert-success border-0 rounded-3 small d-flex align-items-center gap-2 mb-3">
                                <i class="bi bi-check-circle-fill"></i>
                                <div>{{ session('success') }}</div>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger border-0 rounded-3 small d-flex align-items-center gap-2 mb-3">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                                <div>{{ session('error') }}</div>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label small fw-semibold text-dark">Alamat Email</label>
                                <div class="input-group auth-input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email"
                                           id="email"
                                           name="email"
                                           value="{{ old('email') }}"
                                           class="form-control @error('email') is-invalid @enderror"
                                           placeholder="nama@email.com"
                                           required
                                           autofocus>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label small fw-semibold text-dark">Kata Sandi</label>
                                <div class="input-group auth-input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password"
                                           id="password"
                                           name="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           placeholder="Masukkan kata sandi"
                                           required>
                                    <button type="button" class="input-group-text toggle-password" data-target="password" title="Tampilkan/Sembunyikan">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label small text-muted" for="remember">
                                        Ingat Saya
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-gold w-100 py-2 rounded-pill shadow-sm mb-3">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                            </button>

                            <p class="text-center small text-muted mb-0">
                                Belum punya akun?
                                <a href="{{ route('register') }}" class="auth-link">Daftar sekarang</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);
            const icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    });
</script>
@endpush