<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Addon extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'pricing_type',
        'icon',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function bookingAddons(): HasMany
    {
        return $this->hasMany(BookingAddon::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function calculateSubtotal(int $nights, int $quantity = 1): int
    {
        $multiplier = $this->pricing_type === 'per_night' ? $nights : 1;

        return $this->price * $quantity * $multiplier;
    }

    public function getPricingLabelAttribute(): string
    {
        return $this->pricing_type === 'per_night' ? '/ malam' : '/ menginap';
    }
}
