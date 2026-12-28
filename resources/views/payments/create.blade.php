@extends('layouts.app')

@section('title', 'Pembayaran Booking #' . $booking->id)

@section('content')
<div class="mx-auto" style="max-width: 720px;">
    <a href="{{ route('bookings.show', $booking) }}" class="btn btn-dark btn-sm mb-3">&larr; Kembali ke Detail Booking</a>
    <h1 class="mb-3">Pembayaran Booking #{{ $booking->id }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($booking->payment?->status === 'rejected')
        <div class="alert alert-warning">Bukti sebelumnya ditolak admin. Silakan bayar ulang dan upload bukti yang benar.</div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-4">Kamar</dt>
                <dd class="col-sm-8">{{ $booking->room?->name ?? '-' }}</dd>

                <dt class="col-sm-4">Periode</dt>
                <dd class="col-sm-8">{{ optional($booking->check_in)->format('d-m-Y') }} s/d {{ optional($booking->check_out)->format('d-m-Y') }}</dd>

                <dt class="col-sm-4">Total Bayar</dt>
                <dd class="col-sm-8 fw-bold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</dd>

                <dt class="col-sm-4">Metode</dt>
                <dd class="col-sm-8">QRIS</dd>
            </dl>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body text-center">
            <h5 class="card-title">Scan QRIS untuk Membayar</h5>
            <p class="text-muted mb-3">
                Scan dengan aplikasi e-wallet / m-banking, lalu masukkan nominal
                <strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>.
            </p>
            <img src="{{ asset('images/qris.jpeg') }}" alt="QRIS Homestay" class="img-fluid mb-3" style="max-width: 280px;">
            <div>
                <a href="{{ asset('images/qris.jpeg') }}" download="qris-homestay.png" class="btn btn-dark btn-sm">Download QRIS (PNG)</a>
            </div>
        </div>
    </div>

    <form action="{{ route('payments.store', $booking) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="proof" class="form-label">Upload Bukti Pembayaran (JPG/PNG/PDF, maks. 2 MB)</label>
            <input type="file" name="proof" id="proof" class="form-control @error('proof') is-invalid @enderror" accept=".jpg,.jpeg,.png,.pdf" required>
            @error('proof')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-dark">Kirim Bukti Pembayaran</button>
    </form>
</div>
@endsection
