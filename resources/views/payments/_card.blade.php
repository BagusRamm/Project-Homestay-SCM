{{-- Dipakai di bookings/show.blade.php: @include('payments._card', ['booking' => $booking]) --}}
@php($payment = $booking->payment)

<div class="noir-card mt-4">
    <div class="p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 fw-bold mb-0"><i class="bi bi-credit-card-2-front text-primary me-2" aria-hidden="true"></i>Pembayaran</h2>
            @if ($payment)
                <span class="badge rounded-pill text-bg-{{ $payment->status_badge }}">{{ $payment->status_label }}</span>
            @endif
        </div>

        @if ($errors->any())
            <div class="alert alert-danger rounded-3">{{ $errors->first() }}</div>
        @endif

        @if ($payment)
            <p class="mb-3 text-muted">
                Jumlah: <strong class="text-dark tabular-nums">Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong>
            </p>
        @else
            <p class="text-muted mb-3">Belum ada pembayaran untuk booking ini.</p>
        @endif

        <div class="d-flex flex-wrap gap-2 align-items-center">
            @if ($payment?->proof)
                <a href="{{ route('payments.proof', $payment) }}" target="_blank" class="btn btn-noir-outline btn-sm">
                    <i class="bi bi-file-earmark-image me-1" aria-hidden="true"></i>Lihat Bukti
                </a>
            @endif

            @if (auth()->user()->role === 'customer' && \App\Models\Payment::canPay($booking))
                <a href="{{ route('payments.create', $booking) }}" class="btn btn-noir-purple btn-sm px-3">
                    <i class="bi bi-qr-code-scan me-1" aria-hidden="true"></i>{{ $payment ? 'Upload Ulang Bukti' : 'Bayar Sekarang' }}
                </a>
            @endif
        </div>

        @if (auth()->user()->role === 'customer' && $booking->status === 'paid' && $payment?->status === 'confirmed')
            <div class="alert alert-success mt-3 mb-0 py-2 rounded-3">
                <i class="bi bi-key-fill me-1" aria-hidden="true"></i>Tunjukkan detail booking ini ke resepsionis untuk mendapatkan kunci kamar.
            </div>
        @endif
    </div>
</div>
