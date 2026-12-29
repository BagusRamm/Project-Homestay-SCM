@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
    @auth
        @if (auth()->user()->role === 'admin')
            <h1 class="mb-3">Selamat datang, Admin Homestay</h1>
        @else
            <h1 class="mb-3">Selamat datang di Homestay SCM</h1>
        @endif
    @else
        <h1 class="mb-3">Selamat datang di Homestay SCM</h1>
    @endauth

    <div class="d-flex flex-wrap gap-2">
        @if (!auth()->check() || auth()->user()->role === 'admin')
            <a href="{{ url('/kamar') }}" class="btn btn-dark">Lihat Kamar</a>
        @endif

        @auth
            @if (auth()->user()->role === 'admin')
                <a href="{{ url('/admin/kamar') }}" class="btn btn-dark">Kelola Kamar</a>
                <a href="{{ url('/admin/pembayaran') }}" class="btn btn-dark">Kelola Pembayaran</a>
            @else
                <a href="{{ url('/booking') }}" class="btn btn-dark">Booking Saya</a>
            @endif
        @endauth
    </div>

    @auth
        @if (auth()->user()->role !== 'admin')
            @include('rooms._preview')
        @endif
    @endauth
@endsection
