<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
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
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'proof.required' => 'Bukti pembayaran wajib diunggah.',
            'proof.mimes'    => 'Format bukti harus JPG, PNG, atau PDF.',
            'proof.max'      => 'Ukuran bukti maksimal 2 MB.',
        ]);

        // Hapus bukti lama (kalau upload ulang setelah ditolak)
        if ($booking->payment?->proof) {
            Storage::disk('public')->delete($booking->payment->proof);
        }

        $path = $request->file('proof')->store('payments', 'public');

        Payment::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'amount' => $booking->total_price,
                'proof'  => $path,
                'status' => 'pending',
            ]
        );

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu konfirmasi admin.');
    }
}
