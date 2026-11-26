<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CineTix — Pesan Tiket Bioskop Online')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f4f6f9;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-cinetix {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding: 0.85rem 0;
        }
        .brand-logo {
            font-weight: 800;
            letter-spacing: -0.5px;
            font-size: 1.4rem;
            color: #ffffff !important;
        }
        .brand-accent {
            color: #f59e0b;
        }
        .nav-pill-item {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.48rem 1rem;
            border-radius: 999px;
            font-size: 0.9rem;
            font-weight: 600;
            line-height: 1.2;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .navbar-cinetix .nav-link.nav-pill-item {
            color: rgba(255, 255, 255, 0.78);
            border: 1px solid transparent;
        }
        .navbar-cinetix .nav-link.nav-pill-item:hover,
        .navbar-cinetix .nav-link.nav-pill-item.active {
            color: #f59e0b;
            background-color: rgba(245, 158, 11, 0.14);
            border-color: rgba(245, 158, 11, 0.3);
        }
        .nav-pill-outline {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .nav-pill-outline:hover,
        .nav-pill-outline.active {
            color: #f59e0b;
            background-color: rgba(245, 158, 11, 0.14);
            border-color: rgba(245, 158, 11, 0.45);
        }
        .nav-pill-gold {
            background-color: #f59e0b;
            border: 1px solid #f59e0b;
            color: #0f172a;
        }
        .nav-pill-gold:hover,
        .nav-pill-gold.active {
            background-color: #d97706;
            border-color: #d97706;
            color: #ffffff;
        }
        .nav-user-pill {
            color: #f8fafc;
            background-color: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            cursor: default;
        }
        .nav-logout-btn {
            color: rgba(255, 255, 255, 0.85);
            background-color: transparent;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .nav-logout-btn:hover {
            color: #fca5a5;
            background-color: rgba(239, 68, 68, 0.15);
            border-color: rgba(239, 68, 68, 0.4);
        }
        .btn-gold {
            background-color: #f59e0b;
            border-color: #f59e0b;
            color: #0f172a;
            font-weight: 700;
        }
        .btn-gold:hover {
            background-color: #d97706;
            border-color: #d97706;
            color: #ffffff;
        }
        /* Interactive Hero Carousel */
        .hero-cinema {
            position: relative;
            background-color: #0f172a;
            color: #ffffff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            overflow: hidden;
        }
        .hero-slide {
            position: relative;
            min-height: 450px;
            display: flex;
            align-items: center;
        }
        .hero-backdrop {
            position: absolute;
            inset: 0;
            overflow: hidden;
            z-index: 0;
        }
        .hero-backdrop img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            filter: blur(18px) brightness(0.60) saturate(1.3);
            transform: scale(1.15);
        }
        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                rgba(15, 23, 42, 0.82) 0%,
                rgba(15, 23, 42, 0.45) 55%,
                rgba(15, 23, 42, 0.25) 100%
            );
            z-index: 1;
        }
        .hero-content {
            position: relative;
            z-index: 2;
        }
        .hero-poster-card {
            width: 100%;
            max-width: 255px;
            aspect-ratio: 2 / 3;
            border-radius: 1rem;
            overflow: hidden;
            border: 2px solid rgba(245, 158, 11, 0.45);
            box-shadow: 0 22px 45px rgba(0, 0, 0, 0.6);
            transition: transform 0.35s ease;
        }
        .hero-poster-card:hover {
            transform: translateY(-6px) scale(1.02);
        }
        .hero-cinema .carousel-indicators {
            margin-bottom: 1rem;
            z-index: 3;
        }
        .hero-cinema .carousel-indicators [data-bs-target] {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            border: none;
            background-color: rgba(255, 255, 255, 0.35);
            transition: all 0.3s ease;
        }
        .hero-cinema .carousel-indicators .active {
            width: 28px;
            background-color: #f59e0b;
        }
        .hero-nav-btn {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(15, 23, 42, 0.65);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(6px);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            transition: all 0.2s ease;
        }
        .hero-cinema .carousel-control-prev,
        .hero-cinema .carousel-control-next {
            width: 6%;
            z-index: 3;
            opacity: 0.85;
        }
        .hero-cinema .carousel-control-prev:hover .hero-nav-btn,
        .hero-cinema .carousel-control-next:hover .hero-nav-btn {
            background-color: #f59e0b;
            border-color: #f59e0b;
            color: #0f172a;
        }
        /* Cards & Posters */
        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            overflow: hidden;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
        }
        .movie-poster-wrap {
            position: relative;
            aspect-ratio: 2 / 3;
            overflow: hidden;
            background-color: #0f172a;
        }
        .movie-poster-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        .card:hover .movie-poster-wrap img {
            transform: scale(1.06);
        }
        .poster-badge {
            position: absolute;
            top: 0.75rem;
            left: 0.75rem;
            backdrop-filter: blur(6px);
            background: rgba(15, 23, 42, 0.78);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        .footer-cinetix {
            background-color: #0f172a;
            color: rgba(255, 255, 255, 0.65);
            margin-top: auto;
        }

        html, body {
            overflow-x: hidden;
        }
        @media (max-width: 991.98px) {
            .navbar-cinetix .navbar-nav,
            .navbar-cinetix .nav-item {
                width: 100%;
            }
            .navbar-cinetix .nav-pill-item,
            .navbar-cinetix .nav-logout-btn {
                width: 100%;
                justify-content: flex-start;
                padding: 0.6rem 1rem;
            }
        }
        @media (max-width: 575.98px) {
            .form-control,
            .form-select {
                font-size: 16px;
            }
            .footer-cinetix .container {
                text-align: center;
            }
        }
        
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-cinetix sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand brand-logo d-flex align-items-center gap-2" href="{{ route('home') }}">
                <i class="bi bi-film text-warning"></i>
                <span>Cine<span class="brand-accent">Tix</span></span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto ms-lg-3 align-items-lg-center gap-2 mt-3 mt-lg-0">
                    @if(!auth()->check() || auth()->user()->role !== 'admin')
                        <li class="nav-item">
                            <a class="nav-link nav-pill-item {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                                <i class="bi bi-collection-play"></i>
                                <span>Sedang Tayang</span>
                            </a>
                        </li>
                        @auth
                            <li class="nav-item">
                                <a class="nav-link nav-pill-item {{ request()->routeIs('bookings.my') ? 'active' : '' }}" href="{{ route('bookings.my') }}">
                                    <i class="bi bi-ticket-perforated"></i>
                                    <span>Tiket Saya</span>
                                </a>
                            </li>
                        @endauth
                    @else
                        <li class="nav-item">
                            <a class="nav-link nav-pill-item {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.movies.index') }}">
                                <i class="bi bi-speedometer2"></i>
                                <span>Panel Admin</span>
                            </a>
                        </li>
                    @endif
                </ul>

                <ul class="navbar-nav ms-auto align-items-lg-center gap-2 mt-2 mt-lg-0">
                    @guest
                        <li class="nav-item">
                            <a class="nav-pill-item nav-pill-outline {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right"></i>
                                <span>Masuk</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-pill-item nav-pill-gold {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">
                                <i class="bi bi-person-plus-fill"></i>
                                <span>Daftar Sekarang</span>
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <span class="nav-pill-item nav-user-pill">
                                <i class="bi bi-person-circle text-warning"></i>
                                <span>{{ auth()->user()->name }}</span>
                            </span>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-flex m-0">
                                @csrf
                                <button type="submit" class="nav-pill-item nav-logout-btn">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    {{-- Interactive Hero Movie Carousel khusus Beranda --}}
    @if(request()->routeIs('home'))
        @php
            $featuredMovies = \App\Models\Movie::latest()->take(5)->get();
        @endphp

        @if($featuredMovies->isNotEmpty())
            <section class="hero-cinema">
                <div id="heroMovieCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
                    <div class="carousel-indicators">
                        @foreach($featuredMovies as $index => $movie)
                            <button type="button"
                                    data-bs-target="#heroMovieCarousel"
                                    data-bs-slide-to="{{ $index }}"
                                    class="{{ $index === 0 ? 'active' : '' }}"
                                    aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                                    aria-label="Slide {{ $index + 1 }}"></button>
                        @endforeach
                    </div>

                    <div class="carousel-inner">
                        @foreach($featuredMovies as $index => $featured)
                            @php
                                $posterImg = $featured->poster_path
                                    ? (\Illuminate\Support\Str::startsWith($featured->poster_path, ['http://', 'https://'])
                                        ? $featured->poster_path
                                        : (file_exists(public_path($featured->poster_path))
                                            ? asset($featured->poster_path)
                                            : asset('storage/' . $featured->poster_path)))
                                    : 'https://placehold.co/400x600/0f172a/f59e0b?text=' . urlencode($featured->title);

                                $nextShowtime = \App\Models\Showtime::where('movie_id', $featured->id)
                                    ->orderBy('show_date')
                                    ->orderBy('start_time')
                                    ->first();
                            @endphp

                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <div class="hero-slide py-5">
                                    <div class="hero-backdrop" style="background-image: url('{{ $posterImg }}');"></div>
                                    <div class="hero-overlay"></div>

                                    <div class="container hero-content px-4 px-md-5">
                                        <div class="row align-items-center g-4">
                                            <div class="col-lg-8">
                                                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                                    <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill">
                                                        <i class="bi bi-fire me-1"></i> Highlight Tayang 2026
                                                    </span>
                                                    <span class="badge bg-white bg-opacity-10 text-light border border-light border-opacity-10 px-3 py-2 rounded-pill">
                                                        {{ $featured->genre ?? 'Cinema' }}
                                                    </span>
                                                    <span class="badge bg-white bg-opacity-10 text-light border border-light border-opacity-10 px-3 py-2 rounded-pill">
                                                        <i class="bi bi-stopwatch text-warning me-1"></i> {{ $featured->duration_minutes ?? 120 }} Menit
                                                    </span>
                                                </div>

                                                <h1 class="display-5 fw-bold mb-3" style="letter-spacing: -0.02em;">
                                                    {{ $featured->title }}
                                                </h1>

                                                <p class="lead text-light opacity-75 mb-4" style="max-width: 620px; font-size: 1.05rem;">
                                                    {{ \Illuminate\Support\Str::limit(strip_tags($featured->synopsis ?? 'Saksikan keseruan film pilihan di studio CineTix dengan kualitas audio visual terbaik.'), 165) }}
                                                </p>

                                                <div class="d-flex flex-wrap align-items-center gap-3">
                                                    @if($nextShowtime)
                                                        <a href="{{ route('bookings.create', $nextShowtime->id) }}" class="btn btn-gold px-4 py-2 rounded-pill shadow-sm">
                                                            <i class="bi bi-ticket-perforated-fill me-1"></i>
                                                            Pesan Sekarang ({{ \Carbon\Carbon::parse($nextShowtime->start_time)->format('H:i') }} WIB)
                                                        </a>
                                                    @endif
                                                    <a href="#katalog-film" class="btn btn-outline-light px-4 py-2 rounded-pill">
                                                        <i class="bi bi-grid-fill me-1"></i> Semua Jadwal
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="col-lg-4 d-flex justify-content-center justify-content-lg-end">
                                                <div class="hero-poster-card">
                                                    <img src="{{ $posterImg }}"
                                                        alt="{{ $featured->title }}"
                                                        class="w-100 h-100 object-fit-cover"
                                                        onerror="this.src='https://placehold.co/400x600/0f172a/f59e0b?text=CineTix'">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($featuredMovies->count() > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#heroMovieCarousel" data-bs-slide="prev">
                            <span class="hero-nav-btn" aria-hidden="true">
                                <i class="bi bi-chevron-left fs-5"></i>
                            </span>
                            <span class="visually-hidden">Sebelumnya</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#heroMovieCarousel" data-bs-slide="next">
                            <span class="hero-nav-btn" aria-hidden="true">
                                <i class="bi bi-chevron-right fs-5"></i>
                            </span>
                            <span class="visually-hidden">Berikutnya</span>
                        </button>
                    @endif
                </div>
            </section>
        @endif
    @endif

    <main class="py-4">
        @yield('content')
    </main>

    <footer class="footer-cinetix py-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small">
            <div>
                <strong class="text-white">Cine<span class="text-warning">Tix</span></strong> — Sistem Pemesanan Tiket Bioskop Digital
            </div>
            <div>© {{ date('Y') }} Tim Pengembang CineTix. Seluruh hak cipta dilindungi.</div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>