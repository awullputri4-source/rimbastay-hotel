<?php

namespace App\Http\Controllers;

use App\Models\Addon;
use App\Models\Booking;
use App\Models\Cabin;
use App\Models\Review;
use App\Models\Voucher;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredCabins = Cabin::active()
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderBy('price_per_night')
            ->take(6)
            ->get();

        $addons = Addon::active()->take(4)->get();

        $reviews = Review::with(['user', 'cabin'])
            ->latest()
            ->take(3)
            ->get();

        $activeVoucher = Voucher::where('is_active', true)
            ->where(fn ($q) => $q->whereNull('valid_until')->orWhereDate('valid_until', '>=', today()))
            ->first();

        $treesPlanted = (int) Booking::whereIn('status', ['confirmed', 'checked_in', 'checked_out'])
            ->sum('total_nights');

        $totalHappyGuests = Booking::whereIn('status', ['confirmed', 'checked_in', 'checked_out'])->count();
        $avgRating = round((float) (Review::avg('rating') ?? 5.0), 1);

        return view('home', compact(
            'featuredCabins',
            'addons',
            'reviews',
            'activeVoucher',
            'treesPlanted',
            'totalHappyGuests',
            'avgRating',
        ));
    }
}
