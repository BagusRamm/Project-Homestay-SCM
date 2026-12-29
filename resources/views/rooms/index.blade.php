@extends('layouts.app')

@section('title', 'Daftar Kamar')

@section('content')
<div class="mb-4">
    <h1 class="h3 noir-section-title mb-0">Daftar Kamar</h1>
</div>

<div class="d-flex flex-column gap-3">
    @forelse ($rooms as $room)
        <article class="noir-property-card">
            <div class="row g-0">
                <div class="col-md-4 col-lg-3">
                    <div class="noir-property-img-wrap">
                        @if ($room->image_url)
                            <img src="{{ $room->image_url }}" alt="{{ $room->name }}" loading="lazy">
                        @else
                            <div class="noir-room-placeholder">
                                <i class="bi bi-image fs-2 mb-1 opacity-50" aria-hidden="true"></i>
                                <span>Belum ada gambar</span>
                            </div>
                        @endif
                        <span class="noir-overlay-badge">
                            <i class="bi bi-people-fill me-1" aria-hidden="true"></i>{{ $room->capacity }} orang
                        </span>
                    </div>
                </div>

                <div class="col-md-5 col-lg-6 p-3 p-md-4 d-flex flex-column">
                    <h2 class="h5 fw-bold mb-2">
                        <a href="{{ route('rooms.show', $room) }}" class="text-decoration-none" style="color: var(--noir-ink);">
                            {{ $room->name }}
                        </a>
                    </h2>
                    <p class="text-muted small mb-3 flex-grow-1">
                        {{ \Illuminate\Support\Str::limit($room->description ?: 'Kamar nyaman dengan fasilitas lengkap untuk istirahat Anda.', 140) }}
                    </p>
                    <div class="small text-muted">
                        <i class="bi bi-people me-1" aria-hidden="true"></i>Kapasitas: {{ $room->capacity }} orang
                    </div>
                </div>

                <div class="col-md-3 p-3 p-md-4 border-top border-md-top-0 border-md-start d-flex flex-column justify-content-center align-items-md-end text-md-end" style="background: var(--noir-surface-alt);">
                    <div class="w-100">
                        <div class="noir-price fs-4">Rp {{ number_format($room->price, 0, ',', '.') }}</div>
                        <div class="noir-price-unit mb-3">per malam</div>
                        <a href="{{ route('rooms.show', $room) }}" class="btn btn-noir-purple w-100">Lihat Detail</a>
                    </div>
                </div>
            </div>
        </article>
    @empty
        <div class="noir-card p-5 text-center text-muted">
            <i class="bi bi-house-slash fs-1 d-block mb-2 opacity-50" aria-hidden="true"></i>
            Belum ada kamar.
        </div>
    @endforelse
</div>

<div class="mt-4 d-flex justify-content-center">{{ $rooms->links() }}</div>
@endsection
