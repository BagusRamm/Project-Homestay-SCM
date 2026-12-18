@extends('layouts.app')

@section('title', 'Daftar Kamar')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Daftar Kamar</h1>

    <div class="row g-4">
        @forelse ($rooms as $room)
            <div class="col-md-4">
                <div class="card h-100">
                    @if ($room->image_url)
                        <img src="{{ $room->image_url }}" class="card-img-top" alt="{{ $room->name }}" style="height:200px;object-fit:cover">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height:200px">Belum ada gambar</div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $room->name }}</h5>
                        <p class="mb-1">Kapasitas: {{ $room->capacity }} orang</p>
                        <p class="fw-bold">Rp {{ number_format($room->price, 0, ',', '.') }} / malam</p>
                    </div>
                    <div class="card-footer bg-white border-0">
                        <a href="{{ route('rooms.show', $room) }}" class="btn btn-primary w-100">Lihat Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada kamar.</p>
        @endforelse
    </div>

    <div class="mt-4">{{ $rooms->links() }}</div>
</div>
@endsection