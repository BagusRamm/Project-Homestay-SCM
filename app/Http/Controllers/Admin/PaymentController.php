<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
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
        if ($payment->status !== 'pending') {
            return back()->withErrors(['status' => 'Pembayaran ini sudah diproses.']);
        }

        DB::transaction(function () use ($payment) {
            $payment->update(['status' => 'confirmed']);
            $payment->booking->update(['status' => 'paid']);
        });

        return back()->with('success', 'Pembayaran dikonfirmasi. Booking berstatus PAID.');
    }

    public function reject(Payment $payment)
    {
        if ($payment->status !== 'pending') {
            return back()->withErrors(['status' => 'Pembayaran ini sudah diproses.']);
        }

        $payment->update(['status' => 'rejected']);

        return back()->with('success', 'Pembayaran ditolak. Customer bisa upload ulang bukti.');
    }
}
