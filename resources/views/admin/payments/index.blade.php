@extends('layouts.app')

@section('title', 'Konfirmasi Pembayaran')

@section('content')
<div>
    <h1 class="mb-3">Konfirmasi Pembayaran</h1>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="GET" class="mb-3 d-flex gap-2" style="max-width: 360px;">
        <select name="status" class="form-select">
            <option value="">Semua status</option>
            <option value="pending" @selected($status === 'pending')>Menunggu Konfirmasi</option>
            <option value="confirmed" @selected($status === 'confirmed')>Dikonfirmasi</option>
            <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
        </select>
        <button class="btn btn-dark">Filter</button>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Booking</th>
                    <th>Customer</th>
                    <th>Kamar</th>
                    <th>Jumlah</th>
                    <th>Bukti</th>
                    <th>Status</th>
                    <th style="width: 210px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $payment)
                    <tr>
                        <td>
                            <a href="{{ route('bookings.show', $payment->booking_id) }}" class="text-decoration-none fw-semibold">#{{ $payment->booking_id }}</a>
                            @if ($payment->booking && $payment->booking->status !== 'pending')
                                <div>
                                    <span class="badge text-bg-{{ $payment->booking->status === 'paid' ? 'success' : 'secondary' }}">
                                        {{ strtoupper($payment->booking->status) }}
                                    </span>
                                </div>
                            @endif
                        </td>
                        <td>{{ $payment->booking?->user?->name ?? '-' }}</td>
                        <td>{{ $payment->booking?->room?->name ?? '-' }}</td>
                        <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td>
                            @if ($payment->proof)
                                <a href="{{ route('payments.proof', $payment) }}" target="_blank" class="btn btn-outline-dark btn-sm">Lihat</a>
                            @else
                                -
                            @endif
                        </td>
                        <td><span class="badge text-bg-{{ $payment->status_badge }}">{{ $payment->status_label }}</span></td>
                        <td>
                            @if ($payment->status === 'pending')
                                @if ($payment->canConfirm())
                                    <form action="{{ route('admin.payments.confirm', $payment) }}" method="POST" class="d-inline js-swal" data-title="Konfirmasi pembayaran ini?" data-confirm="Ya, konfirmasi">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-dark btn-sm">Konfirmasi</button>
                                    </form>
                                @elseif ($payment->booking?->status !== 'pending')
                                    <span class="d-block small text-danger mb-1">Booking {{ $payment->booking?->status ?? 'tidak tersedia' }}</span>
                                @else
                                    <span class="d-block small text-danger mb-1">Nominal tidak sesuai</span>
                                @endif
                                <form action="{{ route('admin.payments.reject', $payment) }}" method="POST" class="d-inline js-swal" data-title="Tolak pembayaran ini?" data-confirm="Ya, tolak">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Tolak</button>
                                </form>
                            @else
                                <span class="text-muted">Selesai</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada pembayaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $payments->links() }}</div>
</div>

{{-- Package pihak ketiga: SweetAlert2 (dengan fallback confirm bawaan jika CDN gagal dimuat) --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('form.js-swal').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (form.dataset.submitting === '1') {
                e.preventDefault();
                return;
            }

            if (typeof Swal === 'undefined' || typeof Swal.fire !== 'function') {
                if (!window.confirm(form.dataset.title || 'Lanjutkan tindakan ini?')) {
                    e.preventDefault();
                    return;
                }
                form.dataset.submitting = '1';
                return;
            }

            e.preventDefault();
            try {
                Swal.fire({
                    title: form.dataset.title,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: form.dataset.confirm,
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#111111'
                }).then(function (result) {
                    if (result.isConfirmed) {
                        form.dataset.submitting = '1';
                        HTMLFormElement.prototype.submit.call(form);
                    }
                }).catch(function () {
                    if (window.confirm(form.dataset.title || 'Lanjutkan tindakan ini?')) {
                        form.dataset.submitting = '1';
                        HTMLFormElement.prototype.submit.call(form);
                    }
                });
            } catch (err) {
                if (window.confirm(form.dataset.title || 'Lanjutkan tindakan ini?')) {
                    form.dataset.submitting = '1';
                    HTMLFormElement.prototype.submit.call(form);
                }
            }
        });
    });
</script>
@endsection
