@extends('layouts.app')

@section('title', 'Riwayat Booking')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">Riwayat Booking</h1>
        <a href="{{ route('rooms.index') }}" class="btn btn-primary">+ Cari Kamar</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Kamar</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th style="width: 190px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td>{{ $booking->room?->name ?? '-' }}</td>
                        <td>{{ optional($booking->check_in)->format('d-m-Y') }}</td>
                        <td>{{ optional($booking->check_out)->format('d-m-Y') }}</td>
                        <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ match ($booking->status) {
                                'paid' => 'text-bg-success',
                                'cancelled' => 'text-bg-danger',
                                default => 'text-bg-secondary',
                            } }}">{{ strtoupper($booking->status) }}</span>
                        </td>
                        <td>
                            <a href="{{ route('bookings.show', $booking) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            @if ($booking->status === 'pending')
                                <form action="{{ route('bookings.cancel', $booking) }}" method="POST" class="d-inline" onsubmit="return confirm('Batalkan booking ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-outline-danger">Batalkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada riwayat booking.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $bookings->links() }}</div>
</div>
@endsection
