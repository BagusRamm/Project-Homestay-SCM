@extends('layouts.app')

@section('title', 'Riwayat Booking')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h1 class="h3 noir-section-title mb-0">Riwayat Booking</h1>
    <a href="{{ route('rooms.index') }}" class="btn btn-noir-purple">
        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Cari Kamar
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger rounded-3">{{ $errors->first() }}</div>
@endif

<div class="noir-table-card">
    <div class="table-responsive">
        <table class="table noir-table">
            <thead>
                <tr>
                    <th>Kamar</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th style="width: 210px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td class="fw-semibold">{{ $booking->room?->name ?? '-' }}</td>
                        <td class="tabular-nums">{{ optional($booking->check_in)->format('d-m-Y') }}</td>
                        <td class="tabular-nums">{{ optional($booking->check_out)->format('d-m-Y') }}</td>
                        <td class="fw-bold tabular-nums">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge rounded-pill {{ match ($booking->status) {
                                'paid' => 'text-bg-success',
                                'cancelled' => 'text-bg-danger',
                                default => 'text-bg-secondary',
                            } }}">{{ strtoupper($booking->status) }}</span>
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1 align-items-center">
                                <a href="{{ route('bookings.show', $booking) }}" class="btn btn-sm btn-noir-outline">Detail</a>
                                @if ($booking->status === 'pending')
                                    <form action="{{ route('bookings.cancel', $booking) }}" method="POST" class="d-inline" onsubmit="return confirm('Batalkan booking ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">Batalkan</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-calendar-x fs-2 d-block mb-2 opacity-50" aria-hidden="true"></i>
                            Belum ada riwayat booking.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">{{ $bookings->links() }}</div>
@endsection
