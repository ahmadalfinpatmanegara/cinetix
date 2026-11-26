<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin — CineTix')</title>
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
        /* Navbar Khusus Admin */
        .navbar-admin {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border-bottom: 2px solid rgba(245, 158, 11, 0.35);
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
        .admin-role-tag {
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            background-color: rgba(245, 158, 11, 0.18);
            color: #f59e0b;
            border: 1px solid rgba(245, 158, 11, 0.4);
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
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
        .navbar-admin .nav-link.nav-pill-item {
            color: rgba(255, 255, 255, 0.78);
            border: 1px solid transparent;
        }
        .navbar-admin .nav-link.nav-pill-item:hover,
        .navbar-admin .nav-link.nav-pill-item.active {
            color: #f59e0b;
            background-color: rgba(245, 158, 11, 0.14);
            border-color: rgba(245, 158, 11, 0.35);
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

        /* UI/UX Konten & Tabel Admin */
        main h1, main h2, main h3 {
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.02em;
        }
        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 6px 24px rgba(15, 23, 42, 0.06);
            overflow: hidden;
        }
        .card-header {
            background-color: #0f172a;
            color: #ffffff;
            font-weight: 700;
            border-bottom: 2px solid rgba(245, 158, 11, 0.35);
            padding: 0.95rem 1.25rem;
        }
        .table {
            margin-bottom: 0;
            vertical-align: middle;
        }
        .table thead th,
        .table-dark th {
            background-color: #0f172a !important;
            color: #f8fafc !important;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.9rem 1rem;
            border-bottom: 2px solid #f59e0b !important;
        }
        .table tbody td {
            padding: 0.85rem 1rem;
            border-color: #f1f5f9;
            font-size: 0.9rem;
        }
        .table tbody tr:hover {
            background-color: #f8fafc;
        }
        .table tbody img {
            width: 48px;
            height: 68px;
            object-fit: cover;
            border-radius: 0.5rem;
            background-color: #0f172a;
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.15);
        }

        /* Tombol & Form Seragam */
        .btn {
            font-weight: 600;
            border-radius: 0.6rem;
            transition: all 0.2s ease;
        }
        .btn-primary,
        .btn-gold {
            background-color: #f59e0b;
            border-color: #f59e0b;
            color: #0f172a;
            font-weight: 700;
        }
        .btn-primary:hover,
        .btn-gold:hover {
            background-color: #d97706;
            border-color: #d97706;
            color: #ffffff;
        }
        .btn-sm {
            border-radius: 0.5rem;
            padding: 0.35rem 0.75rem;
            font-size: 0.8rem;
        }
        .form-control,
        .form-select {
            border-radius: 0.6rem;
            border-color: #cbd5e1;
            padding: 0.55rem 0.85rem;
        }
        .form-control:focus,
        .form-select:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 0.2rem rgba(245, 158, 11, 0.2);
        }
        .alert {
            border: none;
            border-radius: 0.85rem;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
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
            .navbar-admin .navbar-nav,
            .navbar-admin .nav-item {
                width: 100%;
            }
            .navbar-admin .nav-pill-item,
            .navbar-admin .nav-logout-btn {
                width: 100%;
                justify-content: flex-start;
                padding: 0.6rem 1rem;
            }
        }
        
        @media (max-width: 575.98px) {
            main .d-flex.flex-wrap.gap-2 > a,
            main .d-flex.flex-wrap.gap-2 > button,
            main .btn-gold.rounded-pill {
                width: 100%;
                text-align: center;
            }
            .dataTables_wrapper .row:first-child > div {
                text-align: left !important;
                margin-bottom: 0.5rem;
            }
            .dataTables_wrapper .dataTables_filter input {
                width: 100% !important;
                margin-left: 0 !important;
                margin-top: 0.35rem;
            }
            .footer-cinetix .container {
                text-align: center;
            }
        }

    </style>
    @stack('styles')
</head>
<body>
    @php
        $moviesUrl = \Illuminate\Support\Facades\Route::has('admin.movies.index')
            ? route('admin.movies.index')
            : url('/admin/movies');
        $showtimesUrl = \Illuminate\Support\Facades\Route::has('admin.showtimes.index')
            ? route('admin.showtimes.index')
            : url('/admin/showtimes');
        $bookingsUrl = \Illuminate\Support\Facades\Route::has('admin.bookings.index')
            ? route('admin.bookings.index')
            : url('/admin/bookings');
    @endphp

    <nav class="navbar navbar-expand-lg navbar-dark navbar-admin sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand brand-logo d-flex align-items-center gap-2" href="{{ $moviesUrl }}">
                <i class="bi bi-film text-warning"></i>
                <span>Cine<span class="brand-accent">Tix</span></span>
                <span class="admin-role-tag">Admin</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="adminNavbar">
                <ul class="navbar-nav me-auto ms-lg-3 align-items-lg-center gap-2 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link nav-pill-item {{ request()->routeIs('admin.movies.*') || request()->is('admin/movies*') ? 'active' : '' }}" href="{{ $moviesUrl }}">
                            <i class="bi bi-camera-reels"></i>
                            <span>Kelola Film</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-pill-item {{ request()->routeIs('admin.showtimes.*') || request()->is('admin/showtimes*') ? 'active' : '' }}" href="{{ $showtimesUrl }}">
                            <i class="bi bi-calendar2-week"></i>
                            <span>Jadwal Tayang</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-pill-item {{ request()->routeIs('admin.bookings.*') || request()->is('admin/bookings*') ? 'active' : '' }}" href="{{ $bookingsUrl }}">
                            <i class="bi bi-receipt-cutoff"></i>
                            <span>Data Pemesanan</span>
                        </a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto align-items-lg-center gap-2 mt-2 mt-lg-0">
                    @auth
                        <li class="nav-item">
                            <span class="nav-pill-item nav-user-pill">
                                <i class="bi bi-shield-check text-warning"></i>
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
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        @yield('content')
    </main>

    <footer class="footer-cinetix py-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small">
            <div>
                <strong class="text-white">Cine<span class="text-warning">Tix</span></strong> — Panel Manajemen Bioskop
            </div>
            <div>© {{ date('Y') }} Tim Pengembang CineTix. Seluruh hak cipta dilindungi.</div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('main img').forEach(img => {
                const src = img.getAttribute('src') || '';
                if (src.includes('/storage/images/posters/')) {
                    img.src = src.replace('/storage/images/posters/', '/images/posters/');
                }
                img.onerror = function () {
                    this.onerror = null;
                    this.src = 'https://placehold.co/96x136/0f172a/f59e0b?text=CineTix';
                };
            });
        });
    </script>
    @stack('scripts')
</body>
</html>