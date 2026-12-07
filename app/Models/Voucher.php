<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Voucher extends Model
{
    protected $fillable = [
        'code',
        'description',
        'discount_type',
        'discount_value',
        'max_uses',
        'used_count',
        'valid_until',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'integer',
            'max_uses' => 'integer',
            'used_count' => 'integer',
            'valid_until' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function isUsable(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->valid_until && $this->valid_until->endOfDay()->isPast()) {
            return false;
        }

        if ($this->max_uses !== null && $this->used_count >= $this->max_uses) {
            return false;
        }

        return true;
    }

    public function calculateDiscount(int $subtotal): int
    {
        if ($this->discount_type === 'percent') {
            return (int) round($subtotal * ($this->discount_value / 100));
        }

        return min($subtotal, $this->discount_value);
    }

    public function getFormattedValueAttribute(): string
    {
        if ($this->discount_type === 'percent') {
            return $this->discount_value.'%';
        }

        return 'Rp '.number_format($this->discount_value, 0, ',', '.');
    }
}
