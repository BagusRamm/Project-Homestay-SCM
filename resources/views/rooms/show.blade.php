@extends('layouts.app')

@section('title', $room->name)

@section('content')
<div class="container py-4">
    <a href="{{ route('rooms.index') }}" class="btn btn-dark btn-sm mb-3">&larr; Kembali</a>
    <div class="row g-4">
        <div class="col-md-6">
            @if ($room->image_url)
                <img src="{{ $room->image_url }}" class="img-fluid rounded" alt="{{ $room->name }}">
            @else
                <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded" style="height:300px">Belum ada gambar</div>
            @endif
        </div>
        <div class="col-md-6">
            <h1>{{ $room->name }}</h1>
            <p class="fs-4 fw-bold">Rp {{ number_format($room->price, 0, ',', '.') }} / malam</p>
            <p>Kapasitas: {{ $room->capacity }} orang</p>
            <p>{{ $room->description ?: 'Belum ada deskripsi.' }}</p>

            @guest
                <a href="{{ route('login') }}" class="btn btn-dark">Login untuk memesan</a>
            @else
             @if (auth()->user()->role === 'customer')
                <a href="{{ route('bookings.create', $room) }}" class="btn btn-dark">Pesan Kamar</a>
             @else
                <p class="text-muted">Hanya pelanggan yang dapat memesan kamar.</p>
                @endif
            @endguest
        </div>
    </div>
</div>
@endsection
