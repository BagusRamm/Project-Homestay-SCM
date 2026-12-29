@extends('layouts.app')

@section('title', $room->name)

@section('content')
<a href="{{ route('rooms.index') }}" class="btn btn-noir-outline btn-sm mb-3">&larr; Kembali</a>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="noir-card">
            @if ($room->image_url)
                <img src="{{ $room->image_url }}" class="w-100" alt="{{ $room->name }}" style="max-height: 440px; object-fit: cover;">
            @else
                <div class="noir-room-placeholder" style="height: 360px;">
                    <i class="bi bi-image fs-1 mb-2 opacity-50" aria-hidden="true"></i>
                    <span>Belum ada gambar</span>
                </div>
            @endif
        </div>

        <div class="noir-card p-4 mt-4">
            <h1 class="h3 noir-section-title mb-3">{{ $room->name }}</h1>
            <h2 class="h6 fw-bold text-uppercase small text-muted mb-2">Deskripsi Kamar</h2>
            <p class="text-secondary mb-0" style="line-height: 1.75;">
                {{ $room->description ?: 'Belum ada deskripsi.' }}
            </p>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="noir-card p-4 sticky-lg-top" style="top: 88px; border-top: 4px solid var(--noir-purple);">
            <div class="border-bottom pb-3 mb-3">
                <div class="small text-muted">Harga per malam</div>
                <div class="noir-price fs-3">Rp {{ number_format($room->price, 0, ',', '.') }}</div>
            </div>

            <p class="small text-secondary mb-4">
                <i class="bi bi-people text-primary me-2" aria-hidden="true"></i>Kapasitas: <strong>{{ $room->capacity }} orang</strong>
            </p>

            @guest
                <a href="{{ route('login') }}" class="btn btn-noir-purple w-100 py-2">
                    <i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i>Login untuk memesan
                </a>
            @else
                @if (auth()->user()->role === 'customer')
                    <a href="{{ route('bookings.create', $room) }}" class="btn btn-noir-purple w-100 py-2">
                        <i class="bi bi-calendar2-plus me-1" aria-hidden="true"></i>Pesan Kamar
                    </a>
                @else
                    <div class="alert alert-light border text-muted small mb-0">
                        <i class="bi bi-info-circle me-1" aria-hidden="true"></i>Hanya pelanggan yang dapat memesan kamar.
                    </div>
                @endif
            @endguest
        </div>
    </div>
</div>
@endsection
