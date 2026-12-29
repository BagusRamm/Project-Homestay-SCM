@extends('layouts.app')
@section('title', 'Beranda')

@if (!auth()->check() || auth()->user()->role !== 'admin')
@section('hero')
    <section class="noir-hero" style="background-image: url('{{ asset('images/hero-homestay.webp') }}');">
        <div class="container">
            <div class="noir-hero-inner">
                <h1 class="mb-2">Selamat datang di Homestay SCM</h1>
                @auth
                    <p class="mb-0">Temukan kamar nyaman dengan harga transparan per malam, cek ketersediaan tanggal secara langsung, dan selesaikan pembayaran praktis via QRIS.</p>
                @else
                    <p class="mb-0">Penginapan bersih, tenang, dan siap huni untuk perjalanan bisnis maupun liburan keluarga Anda.</p>
                @endauth
            </div>
        </div>
    </section>
@endsection
@endif

@section('content')
    @auth
        @if (auth()->user()->role === 'admin')
            <section class="noir-admin-portal">
                <div class="noir-admin-banner">
                    <h1 class="h5 fw-bold mb-2 text-center">Selamat datang, Admin Homestay</h1>
                    <p class="mb-0 text-center small opacity-90">Pilih menu pengelolaan.</p>
                </div>

                <div class="noir-admin-menu">
                    <a href="{{ url('/kamar') }}" class="noir-admin-menu-btn">Lihat Kamar</a>
                    <a href="{{ url('/admin/kamar') }}" class="noir-admin-menu-btn">Kelola Kamar</a>
                    <a href="{{ url('/admin/pembayaran') }}" class="noir-admin-menu-btn">Kelola Pembayaran</a>
                </div>
            </section>
        @else
            <div class="noir-action-strip mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ url('/kamar') }}" class="btn btn-noir-purple">
                        <i class="bi bi-search me-1" aria-hidden="true"></i>Jelajahi Kamar
                    </a>
                    <a href="{{ url('/booking') }}" class="btn btn-noir-outline">
                        <i class="bi bi-calendar-check me-1" aria-hidden="true"></i>Booking Saya
                    </a>
                </div>
                <div class="d-flex flex-wrap gap-3 small text-muted">
                    <span><i class="bi bi-check2-circle text-primary me-1" aria-hidden="true"></i>Cek tanggal otomatis</span>
                    <span><i class="bi bi-qr-code-scan text-primary me-1" aria-hidden="true"></i>Pembayaran QRIS</span>
                </div>
            </div>
        @endif
    @else
        <div class="noir-action-strip mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ url('/kamar') }}" class="btn btn-noir-purple">
                    <i class="bi bi-search me-1" aria-hidden="true"></i>Lihat Kamar
                </a>
                <a href="{{ url('/login') }}" class="btn btn-noir-outline">
                    <i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i>Login untuk Memesan
                </a>
            </div>
            <div class="d-flex flex-wrap gap-3 small text-muted">
                <span><i class="bi bi-shield-check text-primary me-1" aria-hidden="true"></i>Tanpa biaya tersembunyi</span>
                <span><i class="bi bi-qr-code-scan text-primary me-1" aria-hidden="true"></i>Pembayaran QRIS</span>
            </div>
        </div>
    @endauth

    @auth
        @if (auth()->user()->role !== 'admin')
            @include('rooms._preview')
        @endif
    @endauth
@endsection
