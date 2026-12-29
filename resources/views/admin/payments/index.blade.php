@extends('layouts.app')

@section('title', 'Konfirmasi Pembayaran')

@section('content')
<div>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <h1 class="h3 noir-section-title mb-0">Konfirmasi Pembayaran</h1>

        <form method="GET" class="d-flex gap-2" style="max-width: 340px;">
            <select name="status" class="form-select" aria-label="Filter status pembayaran">
                <option value="">Semua status</option>
                <option value="pending" @selected($status === 'pending')>Menunggu Konfirmasi</option>
                <option value="confirmed" @selected($status === 'confirmed')>Dikonfirmasi</option>
                <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
            </select>
            <button type="submit" class="btn btn-noir-purple px-3">Filter</button>
        </form>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-3">{{ $errors->first() }}</div>
    @endif

    <div class="noir-table-card">
        <div class="table-responsive">
            <table class="table noir-table">
                <thead>
                    <tr>
                        <th>Booking</th>
                        <th>Customer</th>
                        <th>Kamar</th>
                        <th>Detail Booking</th>
                        <th>Status</th>
                        <th style="width: 220px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td>
                                <span class="fw-semibold">#{{ $payment->booking_id }}</span>
                                @if ($payment->booking && $payment->booking->status !== 'pending')
                                    <div class="mt-1">
                                        <span class="badge rounded-pill text-bg-{{ $payment->booking->status === 'paid' ? 'success' : 'secondary' }}">
                                            {{ strtoupper($payment->booking->status) }}
                                        </span>
                                    </div>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $payment->booking?->user?->name ?? '-' }}</td>
                            <td>{{ $payment->booking?->room?->name ?? '-' }}</td>
                            <td>
                                <a href="{{ route('bookings.show', $payment->booking_id) }}" class="btn btn-noir-outline btn-sm">Lihat Detail</a>
                            </td>
                            <td><span class="badge rounded-pill text-bg-{{ $payment->status_badge }}">{{ $payment->status_label }}</span></td>
                            <td>
                                @if ($payment->status === 'pending')
                                    @if ($payment->canConfirm())
                                        <form action="{{ route('admin.payments.confirm', $payment) }}" method="POST" class="d-inline js-swal" data-title="Konfirmasi pembayaran ini?" data-confirm="Ya, konfirmasi">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-noir-purple btn-sm">Konfirmasi</button>
                                        </form>
                                    @elseif ($payment->booking?->status !== 'pending')
                                        <span class="d-block small text-danger mb-1">Booking {{ $payment->booking?->status ?? 'tidak tersedia' }}</span>
                                    @else
                                        <span class="d-block small text-danger mb-1">Nominal tidak sesuai</span>
                                    @endif
                                    <form action="{{ route('admin.payments.reject', $payment) }}" method="POST" class="d-inline js-swal" data-title="Tolak pembayaran ini?" data-confirm="Ya, tolak">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-3">Tolak</button>
                                    </form>
                                @else
                                    <span class="text-muted small">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">Belum ada pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center">{{ $payments->links() }}</div>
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
                    confirmButtonColor: '#006CE4'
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
