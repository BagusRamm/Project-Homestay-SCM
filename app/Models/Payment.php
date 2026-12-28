<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'booking_id',
        'amount',
        'proof',
        'status', // pending | confirmed | rejected
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /** Booking boleh dibayar jika masih pending dan belum ada bukti / bukti sebelumnya ditolak. */
    public static function canPay(Booking $booking): bool
    {
        $payment = $booking->payment;

        return $booking->status === 'pending'
            && (! $payment || $payment->status === 'rejected');
    }

    /** Pembayaran boleh dikonfirmasi jika masih pending, booking pending, dan nominal sesuai. */
    public function canConfirm(): bool
    {
        $booking = $this->booking;

        return $this->status === 'pending'
            && $booking?->status === 'pending'
            && (int) $this->amount === (int) $booking->total_price;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'confirmed' => 'Lunas / Dikonfirmasi',
            'rejected'  => 'Ditolak',
            default     => 'Menunggu Konfirmasi',
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'confirmed' => 'success',
            'rejected'  => 'danger',
            default     => 'warning',
        };
    }
}
