@extends('layouts.app')

@section('title', 'Pembayaran Booking #' . $booking->id)

@section('content')
<div class="mx-auto" style="max-width: 760px;">
    <a href="{{ route('bookings.show', $booking) }}" class="btn btn-noir-outline btn-sm mb-3">&larr; Kembali ke Detail Booking</a>
    <h1 class="h3 noir-section-title mb-3">Pembayaran Booking #{{ $booking->id }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger rounded-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($booking->payment?->status === 'rejected')
        <div class="alert alert-warning rounded-3">
            <i class="bi bi-exclamation-triangle-fill me-1" aria-hidden="true"></i>
            Bukti sebelumnya ditolak admin. Silakan bayar ulang dan upload bukti yang benar.
        </div>
    @endif

    <div class="noir-card mb-4 p-4" style="border-left: 4px solid var(--noir-purple);">
        <dl class="row mb-0 gy-2">
            <dt class="col-sm-4 text-muted">Kamar</dt>
            <dd class="col-sm-8 fw-semibold">{{ $booking->room?->name ?? '-' }}</dd>

            <dt class="col-sm-4 text-muted">Periode</dt>
            <dd class="col-sm-8 tabular-nums">{{ optional($booking->check_in)->format('d-m-Y') }} s/d {{ optional($booking->check_out)->format('d-m-Y') }}</dd>

            <dt class="col-sm-4 text-muted">Total Bayar</dt>
            <dd class="col-sm-8 noir-price fs-5">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</dd>

            <dt class="col-sm-4 text-muted">Metode</dt>
            <dd class="col-sm-8">QRIS</dd>
        </dl>
    </div>

    <div class="noir-card mb-4 p-4 text-center">
        <h2 class="h5 fw-bold mb-2">Scan QRIS untuk Membayar</h2>
        <p class="text-muted small mb-3">
            Scan dengan aplikasi e-wallet / m-banking, lalu masukkan nominal
            <strong class="text-dark tabular-nums">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>.
        </p>
        <div class="d-inline-block p-3 rounded-4 border mb-3" style="background: var(--noir-surface-alt);">
            <img src="{{ asset('images/qris.jpeg') }}" alt="QRIS Homestay" class="img-fluid rounded-3" style="max-width: 260px;">
        </div>
        <div>
            <a href="{{ asset('images/qris.jpeg') }}" download="qris-homestay.png" class="btn btn-noir-outline btn-sm">
                <i class="bi bi-download me-1" aria-hidden="true"></i>Download QRIS (PNG)
            </a>
        </div>
    </div>

    <form action="{{ route('payments.store', $booking) }}" method="POST" enctype="multipart/form-data" class="noir-card p-4">
        @csrf
        <div class="mb-3">
            <label for="proof" class="form-label fw-semibold">Upload Bukti Pembayaran (JPG/PNG/PDF, maks. 2 MB)</label>
            <input type="file" name="proof" id="proof" class="form-control @error('proof') is-invalid @enderror" accept=".jpg,.jpeg,.png,.pdf" required>
            @error('proof')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-noir-purple px-4">
            <i class="bi bi-upload me-1" aria-hidden="true"></i>Kirim Bukti Pembayaran
        </button>
    </form>
</div>
@endsection
