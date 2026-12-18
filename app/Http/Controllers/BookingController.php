<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::with(['room', 'payment'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function create(Request $request, Room $room)
    {
        $checkIn  = $request->query('check_in');
        $checkOut = $request->query('check_out');

        return view('bookings.create', compact('room', 'checkIn', 'checkOut'));
    }

    public function store(Request $request, Room $room)
    {
        $validated = $request->validate([
            'check_in'  => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
        ]);

        $checkIn  = Carbon::parse($validated['check_in'])->startOfDay();
        $checkOut = Carbon::parse($validated['check_out'])->startOfDay();
        $nights   = max(1, $checkIn->diffInDays($checkOut));

        $booking = DB::transaction(function () use ($request, $room, $checkIn, $checkOut, $nights) {
            // Kunci baris kamar agar 2 user tidak lolos cek bentrok bersamaan
            Room::whereKey($room->id)->lockForUpdate()->first();

            $isConflict = Booking::where('room_id', $room->id)
                ->whereIn('status', ['pending', 'confirmed', 'paid'])
                ->where('check_in', '<', $checkOut->toDateString())
                ->where('check_out', '>', $checkIn->toDateString())
                ->exists();

            if ($isConflict) {
                return null;
            }

            return Booking::create([
                'user_id'     => $request->user()->id,
                'room_id'     => $room->id,
                'check_in'    => $checkIn->toDateString(),
                'check_out'   => $checkOut->toDateString(),
                'total_price' => (int) $room->price * $nights,
                'status'      => 'pending',
            ]);
        });

        if (! $booking) {
            return back()
                ->withInput()
                ->withErrors([
                    'check_in' => 'Kamar sudah terbooking pada rentang tanggal tersebut. Silakan pilih tanggal lain.',
                ]);
        }

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Booking berhasil dibuat. Silakan lanjutkan proses pembayaran.');
    }

    public function show(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id || $request->user()->role === 'admin', 403);

        $booking->load(['room', 'payment', 'user']);

        return view('bookings.show', compact('booking'));
    }

    public function cancel(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if ($booking->status !== 'pending') {
            return back()->withErrors([
                'status' => 'Hanya booking berstatus pending yang dapat dibatalkan.',
            ]);
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking berhasil dibatalkan.');
    }
}
