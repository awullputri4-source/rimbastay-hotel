<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    public const STATUSES = [
        'pending_payment' => 'Menunggu Pembayaran',
        'waiting_verification' => 'Menunggu Verifikasi',
        'confirmed' => 'Terkonfirmasi',
        'checked_in' => 'Checked-In',
        'checked_out' => 'Selesai (Checked-Out)',
        'cancelled' => 'Dibatalkan',
    ];

    protected $fillable = [
        'booking_code',
        'user_id',
        'cabin_id',
        'voucher_id',
        'check_in',
        'check_out',
        'total_nights',
        'guests_count',
        'cabin_subtotal',
        'addons_subtotal',
        'discount_amount',
        'total_price',
        'special_request',
        'payment_proof',
        'paid_at',
        'status',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'check_in' => 'date',
            'check_out' => 'date',
            'paid_at' => 'datetime',
            'total_nights' => 'integer',
            'guests_count' => 'integer',
            'cabin_subtotal' => 'integer',
            'addons_subtotal' => 'integer',
            'discount_amount' => 'integer',
            'total_price' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cabin(): BelongsTo
    {
        return $this->belongsTo(Cabin::class);
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    public function bookingAddons(): HasMany
    {
        return $this->hasMany(BookingAddon::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'pending_payment' => 'bg-amber-100 text-amber-800 border-amber-200',
            'waiting_verification' => 'bg-blue-100 text-blue-800 border-blue-200',
            'confirmed' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'checked_in' => 'bg-teal-100 text-teal-800 border-teal-200',
            'checked_out' => 'bg-stone-200 text-stone-800 border-stone-300',
            'cancelled' => 'bg-rose-100 text-rose-800 border-rose-200',
            default => 'bg-stone-100 text-stone-700 border-stone-200',
        };
    }

    public function getPaymentProofUrlAttribute(): ?string
    {
        return $this->payment_proof ? asset('storage/'.$this->payment_proof) : null;
    }

    public static function generateBookingCode(): string
    {
        $prefix = 'RMB-'.now()->format('Ymd').'-';
        $last = static::where('booking_code', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('booking_code');

        $seq = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
