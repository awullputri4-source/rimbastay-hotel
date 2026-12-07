<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Cabin extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category',
        'price_per_night',
        'max_guests',
        'size_sqm',
        'view_type',
        'description',
        'facilities',
        'image_path',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'facilities' => 'array',
            'is_active' => 'boolean',
            'price_per_night' => 'integer',
            'max_guests' => 'integer',
            'size_sqm' => 'integer',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeAvailableBetween(Builder $query, string $checkIn, string $checkOut): Builder
    {
        return $query->whereDoesntHave('bookings', function (Builder $bookingQuery) use ($checkIn, $checkOut) {
            $bookingQuery
                ->whereNotIn('status', ['cancelled', 'checked_out'])
                ->where('check_in', '<', $checkOut)
                ->where('check_out', '>', $checkIn);
        });
    }

    public function isAvailableBetween(string $checkIn, string $checkOut, ?int $ignoreBookingId = null): bool
    {
        return ! $this->bookings()
            ->when($ignoreBookingId, fn (Builder $q) => $q->where('id', '!=', $ignoreBookingId))
            ->whereNotIn('status', ['cancelled', 'checked_out'])
            ->where('check_in', '<', $checkOut)
            ->where('check_out', '>', $checkIn)
            ->exists();
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image_path) {
            return asset('images/cabins/forest-cabin.jpg');
        }

        if (Str::startsWith($this->image_path, ['http://', 'https://', '/'])) {
            return $this->image_path;
        }

        if (Str::startsWith($this->image_path, 'images/')) {
            return asset($this->image_path);
        }

        return asset('storage/'.$this->image_path);
    }

    public function getAverageRatingAttribute(): float
    {
        return round((float) ($this->reviews_avg_rating ?? $this->reviews()->avg('rating') ?? 0), 1);
    }
}
