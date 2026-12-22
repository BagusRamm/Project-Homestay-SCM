@php
    $previewRooms = \App\Models\Room::latest()->take(6)->get();
    $totalRooms = \App\Models\Room::count();
@endphp

<h2 class="h4 mt-4 mb-3">Kamar Tersedia</h2>

<div class="row g-4">
    @forelse ($previewRooms as $room)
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
                    <a href="{{ route('rooms.show', $room) }}" class="btn btn-dark w-100">Lihat Detail</a>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada kamar.</p>
    @endforelse
</div>

@if ($totalRooms > 6)
    <p class="mt-3">
        <a href="{{ route('rooms.index') }}" class="text-dark">Lihat semua kamar &rarr;</a>
    </p>
@endif