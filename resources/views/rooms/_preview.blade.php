@php
    $previewRooms = \App\Models\Room::latest()->take(6)->get();
    $totalRooms = \App\Models\Room::count();
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center mt-4 mb-3 gap-2">
    <h2 class="h4 noir-section-title mb-0">Kamar Tersedia</h2>
    @if ($totalRooms > 6)
        <a href="{{ route('rooms.index') }}" class="btn btn-noir-outline btn-sm">
            Lihat semua kamar &rarr;
        </a>
    @endif
</div>

<div class="row g-4">
    @forelse ($previewRooms as $room)
        <div class="col-md-6 col-lg-4">
            <div class="noir-grid-card h-100 d-flex flex-column">
                <div class="noir-room-img-wrap">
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
                <div class="p-3 d-flex flex-column flex-grow-1">
                    <h5 class="fw-bold mb-1">{{ $room->name }}</h5>
                    <p class="text-muted small mb-3 flex-grow-1">
                        {{ \Illuminate\Support\Str::limit($room->description ?: 'Kamar nyaman siap huni untuk perjalanan Anda.', 85) }}
                    </p>
                    <div class="border-top pt-3 d-flex justify-content-between align-items-center gap-2">
                        <div>
                            <div class="noir-price">Rp {{ number_format($room->price, 0, ',', '.') }}</div>
                            <div class="noir-price-unit">per malam</div>
                        </div>
                        <a href="{{ route('rooms.show', $room) }}" class="btn btn-noir-purple btn-sm px-3">Lihat Detail</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="noir-card p-5 text-center text-muted">
                <i class="bi bi-house-slash fs-1 d-block mb-2 opacity-50" aria-hidden="true"></i>
                Belum ada kamar.
            </div>
        </div>
    @endforelse
</div>

@if ($totalRooms > 6)
    <p class="mt-3 text-end">
        <a href="{{ route('rooms.index') }}" class="fw-semibold text-decoration-none">Lihat semua kamar &rarr;</a>
    </p>
@endif
