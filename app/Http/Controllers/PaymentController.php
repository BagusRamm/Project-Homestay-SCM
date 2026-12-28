<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function create(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        $booking->load(['room', 'payment']);

        if (! Payment::canPay($booking)) {
            return redirect()
                ->route('bookings.show', $booking)
                ->withErrors(['payment' => 'Booking ini tidak dapat dibayar (sudah dibayar, menunggu konfirmasi, atau dibatalkan).']);
        }

        return view('payments.create', compact('booking'));
    }

    public function store(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        $booking->load('payment');

        if (! Payment::canPay($booking)) {
            return redirect()
                ->route('bookings.show', $booking)
                ->withErrors(['payment' => 'Booking ini tidak dapat dibayar.']);
        }

        $request->validate([
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'mimetypes:image/jpeg,image/png,application/pdf', 'max:2048'],
        ], [
            'proof.required'  => 'Bukti pembayaran wajib diunggah.',
            'proof.mimes'     => 'Format bukti harus JPG, PNG, atau PDF.',
            'proof.mimetypes' => 'Tipe file bukti harus JPG, PNG, atau PDF yang valid.',
            'proof.max'       => 'Ukuran bukti maksimal 2 MB.',
        ]);

        $newPath = $request->file('proof')->store('payments', 'local');
        $oldProof = null;

        try {
            $saved = DB::transaction(function () use ($booking, $newPath, &$oldProof) {
                $lockedBooking = Booking::whereKey($booking->id)->lockForUpdate()->first();

                if (! $lockedBooking) {
                    return false;
                }

                $existingPayment = Payment::where('booking_id', $lockedBooking->id)->lockForUpdate()->first();
                $lockedBooking->setRelation('payment', $existingPayment);

                if (! Payment::canPay($lockedBooking)) {
                    return false;
                }

                $oldProof = $existingPayment?->proof;

                Payment::updateOrCreate(
                    ['booking_id' => $lockedBooking->id],
                    [
                        'amount' => $lockedBooking->total_price,
                        'proof'  => $newPath,
                        'status' => 'pending',
                    ]
                );

                return true;
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($newPath);
            throw $e;
        }

        if (! $saved) {
            Storage::disk('local')->delete($newPath);

            return redirect()
                ->route('bookings.show', $booking)
                ->withErrors(['payment' => 'Booking ini tidak dapat dibayar.']);
        }

        // Hapus bukti lama setelah transaksi database berhasil commit
        if ($oldProof && $oldProof !== $newPath) {
            Storage::disk('local')->delete($oldProof);
            Storage::disk('public')->delete($oldProof);
        }

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu konfirmasi admin.');
    }

    public function proof(Request $request, Payment $payment)
    {
        $payment->loadMissing('booking');

        abort_unless(
            $request->user()->role === 'admin' || $payment->booking?->user_id === $request->user()->id,
            403
        );

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        abort_unless($payment->proof && $disk->exists($payment->proof), 404);

        return $disk->response($payment->proof, null, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
