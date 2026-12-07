<?php

namespace App\Http\Controllers;

use App\Models\Addon;
use App\Models\Cabin;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CabinController extends Controller
{
    public function index(Request $request): View
    {
        $checkIn = $request->query('check_in');
        $checkOut = $request->query('check_out');
        $guests = (int) $request->query('guests', 0);
        $category = $request->query('category');
        $sort = $request->query('sort', 'recommended');

        $dateFilterActive = false;
        $dateError = null;

        if ($checkIn && $checkOut) {
            try {
                $inDate = Carbon::parse($checkIn);
                $outDate = Carbon::parse($checkOut);
                if ($outDate->gt($inDate)) {
                    $dateFilterActive = true;
                } else {
                    $dateError = 'Tanggal Check-out harus setelah tanggal Check-in.';
                }
            } catch (\Throwable) {
                $dateError = 'Format tanggal tidak valid.';
            }
        }

        $query = Cabin::active()
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        if ($dateFilterActive) {
            $query->availableBetween($checkIn, $checkOut);
        }

        if ($guests > 0) {
            $query->where('max_guests', '>=', $guests);
        }

        if ($category) {
            $query->where('category', $category);
        }

        match ($sort) {
            'price_asc' => $query->orderBy('price_per_night', 'asc'),
            'price_desc' => $query->orderBy('price_per_night', 'desc'),
            'rating' => $query->orderByDesc('reviews_avg_rating'),
            default => $query->orderBy('id', 'asc'),
        };

        $cabins = $query->get();
        $categories = Cabin::active()->select('category')->distinct()->pluck('category');

        return view('cabins.index', compact(
            'cabins',
            'categories',
            'checkIn',
            'checkOut',
            'guests',
            'category',
            'sort',
            'dateFilterActive',
            'dateError',
        ));
    }

    public function show(Request $request, Cabin $cabin): View
    {
        abort_unless($cabin->is_active || ($request->user()?->isAdmin()), 404);

        $cabin->load(['reviews.user']);
        $cabin->loadAvg('reviews', 'rating')->loadCount('reviews');

        $addons = Addon::active()->get();

        $upcomingBookedRanges = $cabin->bookings()
            ->whereNotIn('status', ['cancelled', 'checked_out'])
            ->whereDate('check_out', '>=', today())
            ->orderBy('check_in')
            ->get(['check_in', 'check_out']);

        $defaultCheckIn = $request->query('check_in', now()->addDays(2)->toDateString());
        $defaultCheckOut = $request->query('check_out', now()->addDays(4)->toDateString());
        $defaultGuests = min(max((int) $request->query('guests', 2), 1), $cabin->max_guests);

        return view('cabins.show', compact(
            'cabin',
            'addons',
            'upcomingBookedRanges',
            'defaultCheckIn',
            'defaultCheckOut',
            'defaultGuests',
        ));
    }
}
