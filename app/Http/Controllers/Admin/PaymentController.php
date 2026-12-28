<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $payments = Payment::with(['booking.user', 'booking.room'])
            ->when(in_array($status, ['pending', 'confirmed', 'rejected'], true),
                fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.payments.index', compact('payments', 'status'));
    }

    public function confirm(Payment $payment)
    {
        $roomId = $payment->booking?->room_id;

        $error = DB::transaction(function () use ($payment, $roomId) {
            // Samakan urutan lock dengan BookingController::store() untuk mencegah deadlock
            if ($roomId) {
                Room::whereKey($roomId)->lockForUpdate()->first();
            }

            $lockedPayment = Payment::whereKey($payment->id)->lockForUpdate()->first();

            if (! $lockedPayment || $lockedPayment->status !== 'pending') {
                return 'Pembayaran ini sudah diproses.';
            }

            $booking = Booking::whereKey($lockedPayment->booking_id)->lockForUpdate()->first();

            if (! $booking || $booking->status !== 'pending') {
                return 'Pembayaran tidak dapat dikonfirmasi karena booking sudah tidak berstatus pending.';
            }

            if ((int) $lockedPayment->amount !== (int) $booking->total_price) {
                return 'Nominal pembayaran tidak sesuai dengan total harga booking.';
            }

            $hasActiveConflict = Booking::where('room_id', $booking->room_id)
                ->whereKeyNot($booking->id)
                ->whereIn('status', ['confirmed', 'paid'])
                ->where('check_in', '<', $booking->check_out->toDateString())
                ->where('check_out', '>', $booking->check_in->toDateString())
                ->exists();

            if ($hasActiveConflict) {
                return 'Pembayaran tidak dapat dikonfirmasi karena kamar sudah terbooking pada tanggal tersebut.';
            }

            $lockedPayment->update(['status' => 'confirmed']);
            $booking->update(['status' => 'paid']);

            return null;
        });

        if ($error) {
            return back()->withErrors(['status' => $error]);
        }

        return back()->with('success', 'Pembayaran dikonfirmasi. Booking berstatus PAID.');
    }

    public function reject(Payment $payment)
    {
        $result = DB::transaction(function () use ($payment) {
            $lockedPayment = Payment::whereKey($payment->id)->lockForUpdate()->first();

            if (! $lockedPayment || $lockedPayment->status !== 'pending') {
                return ['error' => 'Pembayaran ini sudah diproses.'];
            }

            $booking = Booking::whereKey($lockedPayment->booking_id)->lockForUpdate()->first();

            $lockedPayment->update(['status' => 'rejected']);

            return [
                'message' => $booking?->status === 'pending'
                    ? 'Pembayaran ditolak. Customer bisa upload ulang bukti.'
                    : 'Pembayaran ditolak.',
            ];
        });

        if (isset($result['error'])) {
            return back()->withErrors(['status' => $result['error']]);
        }

        return back()->with('success', $result['message']);
    }
}
