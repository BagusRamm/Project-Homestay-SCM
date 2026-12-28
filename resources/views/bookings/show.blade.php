@extends('layouts.app')

@section('title', 'Detail Booking #' . $booking->id)

@section('content')
<div class="container py-4" style="max-width: 720px;">
    @if (auth()->user()->role === 'admin')
        <a href="{{ route('admin.payments.index') }}" class="btn btn-dark btn-sm mb-3 text-decoration-none">&larr; Kembali ke Pembayaran</a>
    @else
        <a href="{{ route('bookings.index') }}" class="btn btn-dark btn-sm mb-3 text-decoration-none">&larr; Kembali ke Riwayat</a>
    @endif
    <h1 class="mb-3">Detail Booking #{{ $booking->id }}</h1>

    <div class="card">
        <div class="card-body">
            <dl class="row mb-0">
                @if (auth()->user()->role === 'admin')
                    <dt class="col-sm-4">Customer</dt>
                    <dd class="col-sm-8">{{ $booking->user?->name ?? '-' }}</dd>
                @endif

                <dt class="col-sm-4">Kamar</dt>
                <dd class="col-sm-8">{{ $booking->room?->name ?? '-' }}</dd>

                <dt class="col-sm-4">Check-in</dt>
                <dd class="col-sm-8">{{ optional($booking->check_in)->format('d-m-Y') }}</dd>

                <dt class="col-sm-4">Check-out</dt>
                <dd class="col-sm-8">{{ optional($booking->check_out)->format('d-m-Y') }}</dd>

                <dt class="col-sm-4">Total Harga</dt>
                <dd class="col-sm-8 fw-bold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</dd>

                <dt class="col-sm-4">Status Booking</dt>
                <dd class="col-sm-8">
                    <span class="badge {{ match ($booking->status) {
                        'paid' => 'text-bg-success',
                        'cancelled' => 'text-bg-danger',
                        default => 'text-bg-secondary',
                    } }}">{{ strtoupper($booking->status) }}</span>
                </dd>

                <dt class="col-sm-4">Status Pembayaran</dt>
                <dd class="col-sm-8">{{ $booking->payment?->status ?? 'Belum ada pembayaran' }}</dd>
            </dl>
        </div>
    </div>

    @include('payments._card', ['booking' => $booking])
</div>
@endsection
