{{-- Dipakai di bookings/show.blade.php: @include('payments._card', ['booking' => $booking]) --}}
@php($payment = $booking->payment)

<div class="card mt-3">
    <div class="card-body">
        <h5 class="card-title">Pembayaran</h5>

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        @if ($payment)
            <p class="mb-1">
                Status:
                <span class="badge text-bg-{{ $payment->status_badge }}">{{ $payment->status_label }}</span>
            </p>
            <p class="mb-2">Jumlah: <strong>Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong></p>
        @else
            <p class="text-muted mb-2">Belum ada pembayaran untuk booking ini.</p>
        @endif

        <div class="d-flex flex-wrap gap-2 align-items-center">
            @if ($payment?->proof)
                <a href="{{ route('payments.proof', $payment) }}" target="_blank" class="btn btn-outline-dark btn-sm">Lihat Bukti</a>
            @endif

            @if (auth()->user()->role === 'customer' && \App\Models\Payment::canPay($booking))
                <a href="{{ route('payments.create', $booking) }}" class="btn btn-dark btn-sm">
                    {{ $payment ? 'Upload Ulang Bukti' : 'Bayar Sekarang' }}
                </a>
            @endif
        </div>

        @if (auth()->user()->role === 'customer' && $booking->status === 'paid' && $payment?->status === 'confirmed')
            <div class="alert alert-success mt-3 mb-0 py-2">
                Tunjukkan detail booking ini ke resepsionis untuk mendapatkan kunci kamar.
            </div>
        @endif
    </div>
</div>
