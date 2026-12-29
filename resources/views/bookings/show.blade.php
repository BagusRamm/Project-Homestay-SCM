@extends('layouts.app')

@section('title', 'Detail Booking #' . $booking->id)

@section('content')
<div class="mx-auto" style="max-width: 760px;">
    @if (auth()->user()->role === 'admin')
        <a href="{{ route('admin.payments.index') }}" class="btn btn-noir-outline btn-sm mb-3 text-decoration-none">&larr; Kembali ke Pembayaran</a>
    @else
        <a href="{{ route('bookings.index') }}" class="btn btn-noir-outline btn-sm mb-3 text-decoration-none">&larr; Kembali ke Riwayat</a>
    @endif

    @php
        $statusClass = match ($booking->status) {
            'paid' => 'text-bg-success',
            'cancelled' => 'text-bg-danger',
            default => 'text-bg-secondary',
        };
    @endphp

    <h1 class="h3 noir-section-title mb-3">Detail Booking #{{ $booking->id }}</h1>

    <div class="noir-card" style="border-top: 4px solid var(--noir-purple);">
        <div class="p-4">
            <dl class="row mb-0 gy-2">
                @if (auth()->user()->role === 'admin')
                    <dt class="col-sm-4 text-muted">Customer</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $booking->user?->name ?? '-' }}</dd>
                @endif

                <dt class="col-sm-4 text-muted">Kamar</dt>
                <dd class="col-sm-8 fw-semibold">{{ $booking->room?->name ?? '-' }}</dd>

                <dt class="col-sm-4 text-muted">Check-in</dt>
                <dd class="col-sm-8 tabular-nums">{{ optional($booking->check_in)->format('d-m-Y') }}</dd>

                <dt class="col-sm-4 text-muted">Check-out</dt>
                <dd class="col-sm-8 tabular-nums">{{ optional($booking->check_out)->format('d-m-Y') }}</dd>

                <dt class="col-sm-4 text-muted">Total Harga</dt>
                <dd class="col-sm-8 noir-price fs-5">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</dd>

                <dt class="col-sm-4 text-muted">Status Booking</dt>
                <dd class="col-sm-8">
                    <span class="badge rounded-pill {{ $statusClass }}">{{ strtoupper($booking->status) }}</span>
                </dd>

                <dt class="col-sm-4 text-muted">Status Pembayaran</dt>
                <dd class="col-sm-8">{{ $booking->payment?->status ?? 'Belum ada pembayaran' }}</dd>
            </dl>
        </div>
    </div>

    @include('payments._card', ['booking' => $booking])
</div>
@endsection
