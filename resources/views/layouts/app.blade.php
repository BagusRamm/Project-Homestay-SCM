<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Homestay SCM')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/homestay-theme.css') }}" rel="stylesheet">
</head>
<body>
<a href="#main-content" class="noir-skip-link">Lewati ke konten utama</a>

<nav class="navbar navbar-expand-lg navbar-dark noir-navbar sticky-top" aria-label="Navigasi utama">
    <div class="container">
        <a class="navbar-brand noir-brand" href="{{ url('/') }}">
            <span class="noir-brand-badge" aria-hidden="true">
                <i class="bi bi-houses-fill"></i>
            </span>
            <span>Homestay SCM</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#noirNavbar" aria-controls="noirNavbar" aria-expanded="false" aria-label="Buka menu navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="noirNavbar">
            <ul class="navbar-nav me-auto ms-lg-3 gap-1 my-2 my-lg-0">
                <li class="nav-item">
                    <a class="nav-link noir-nav-pill {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                        <i class="bi bi-house-door" aria-hidden="true"></i>
                        <span>Beranda</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link noir-nav-pill {{ request()->is('kamar*') ? 'active' : '' }}" href="{{ route('rooms.index') }}">
                        <i class="bi bi-door-open" aria-hidden="true"></i>
                        <span>Kamar</span>
                    </a>
                </li>
                @auth
                    @if (auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link noir-nav-pill {{ request()->is('admin/kamar*') ? 'active' : '' }}" href="{{ route('admin.rooms.index') }}">
                                <i class="bi bi-sliders" aria-hidden="true"></i>
                                <span>Kelola Kamar</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link noir-nav-pill {{ request()->is('admin/pembayaran*') ? 'active' : '' }}" href="{{ route('admin.payments.index') }}">
                                <i class="bi bi-credit-card-2-front" aria-hidden="true"></i>
                                <span>Kelola Pembayaran</span>
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link noir-nav-pill {{ request()->is('booking*') ? 'active' : '' }}" href="{{ route('bookings.index') }}">
                                <i class="bi bi-calendar-check" aria-hidden="true"></i>
                                <span>Booking Saya</span>
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex gap-2 align-items-center">
                @auth
                    <span class="noir-user-pill">
                        <i class="bi bi-person-circle" aria-hidden="true"></i>
                        <span>{{ auth()->user()->name }}</span>
                    </span>
                    <form action="{{ url('/logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm rounded-3 px-3">Logout</button>
                    </form>
                @else
                    <a href="{{ url('/login') }}" class="btn btn-outline-light btn-sm rounded-3 px-3">Login</a>
                    <a href="{{ url('/register') }}" class="btn btn-noir-purple btn-sm px-3">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

@yield('hero')

<main id="main-content" class="container py-4">
    @yield('content')
</main>

<footer class="noir-footer py-3 mt-5">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <strong class="text-dark">Homestay SCM</strong> &middot; Penginapan nyaman, pemesanan mudah &amp; terpercaya.
        </div>
        <div>&copy; {{ date('Y') }} Homestay SCM</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@if (session('success'))
<div class="toast-container position-fixed top-0 end-0 p-3 mt-5" style="z-index: 1080;">
    <div id="toastSuccess" class="toast text-bg-success border-0 rounded-3 shadow" role="alert" data-bs-delay="3000">
        <div class="d-flex">
            <div class="toast-body"><i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>{{ session('success') }}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
        </div>
    </div>
</div>
<script>
    new bootstrap.Toast(document.getElementById('toastSuccess')).show();
</script>
@endif
</body>
</html>
