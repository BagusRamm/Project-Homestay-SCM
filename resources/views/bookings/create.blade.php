@extends('layouts.app')

@section('title', 'Booking ' . $room->name)

@section('content')
<div class="mx-auto" style="max-width: 760px;">
    <a href="{{ route('rooms.show', $room) }}" class="btn btn-noir-outline btn-sm mb-3 text-decoration-none">&larr; Kembali ke Detail Kamar</a>
    <h1 class="h3 noir-section-title mb-3">Booking Kamar: {{ $room->name }}</h1>

    <div class="noir-card mb-4" style="border-left: 4px solid var(--noir-purple);">
        <div class="p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="fw-bold">{{ $room->name }}</div>
                <div class="text-muted small"><i class="bi bi-people me-1" aria-hidden="true"></i>Kapasitas maksimal: {{ $room->capacity }} orang</div>
            </div>
            <div class="text-md-end">
                <div class="small text-muted">Harga per malam</div>
                <div class="noir-price fs-4" id="room-price" data-price="{{ (int) $room->price }}">
                    Rp {{ number_format($room->price, 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('bookings.store', $room) }}" method="POST" class="noir-card p-4">
        @csrf

        <div class="row g-3">
            <div class="col-md-6">
                <label for="check_in" class="form-label fw-semibold small">Check-in</label>
                <input
                    type="date"
                    id="check_in"
                    name="check_in"
                    min="{{ now()->toDateString() }}"
                    value="{{ old('check_in', $checkIn) }}"
                    class="form-control @error('check_in') is-invalid @enderror"
                    required
                >
                @error('check_in')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="check_out" class="form-label fw-semibold small">Check-out</label>
                <input
                    type="date"
                    id="check_out"
                    name="check_out"
                    min="{{ now()->addDay()->toDateString() }}"
                    value="{{ old('check_out', $checkOut) }}"
                    class="form-control @error('check_out') is-invalid @enderror"
                    required
                >
                @error('check_out')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="border-top mt-4 pt-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="text-muted small">Estimasi durasi: <strong id="night-count" class="tabular-nums">0</strong> malam</div>
                <div class="noir-price fs-4">Total: <span id="total-price">Rp 0</span></div>
            </div>
            <button type="submit" class="btn btn-noir-purple px-4 py-2">
                <i class="bi bi-check2-circle me-1" aria-hidden="true"></i>Konfirmasi Booking
            </button>
        </div>
    </form>
</div>

<script>
(() => {
    const checkIn = document.getElementById('check_in');
    const checkOut = document.getElementById('check_out');
    const price = Number(document.getElementById('room-price')?.dataset.price || 0);
    const nightEl = document.getElementById('night-count');
    const totalEl = document.getElementById('total-price');

    const formatRupiah = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);

    const calc = () => {
        if (!checkIn.value || !checkOut.value) {
            nightEl.textContent = '0';
            totalEl.textContent = formatRupiah(0);
            return;
        }
        const start = new Date(checkIn.value + 'T00:00:00');
        const end = new Date(checkOut.value + 'T00:00:00');
        const diff = Math.round((end - start) / 86400000);
        if (diff > 0) {
            nightEl.textContent = String(diff);
            totalEl.textContent = formatRupiah(diff * price);
        } else {
            nightEl.textContent = '0';
            totalEl.textContent = formatRupiah(0);
        }
    };

    checkIn.addEventListener('change', calc);
    checkOut.addEventListener('change', calc);
    calc();
})();
</script>
@endsection
