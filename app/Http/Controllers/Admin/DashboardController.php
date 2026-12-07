<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Cabin;
use App\Models\Review;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $paidStatuses = ['confirmed', 'checked_in', 'checked_out'];

        $totalRevenue = (int) Booking::whereIn('status', $paidStatuses)->sum('total_price');
        $monthlyRevenue = (int) Booking::whereIn('status', $paidStatuses)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_price');
        $waitingVerification = Booking::where('status', 'waiting_verification')->count();
        $activeCheckIns = Booking::where('status', 'checked_in')->count();
        $totalCabins = Cabin::count();
        $totalGuests = User::where('role', 'guest')->count();
        $treesPlanted = (int) Booking::whereIn('status', $paidStatuses)->sum('total_nights');

        $recentBookings = Booking::with(['user', 'cabin'])
            ->latest()
            ->take(8)
            ->get();

        $recentReviews = Review::with(['user', 'cabin'])
            ->latest()
            ->take(4)
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'monthlyRevenue',
            'waitingVerification',
            'activeCheckIns',
            'totalCabins',
            'totalGuests',
            'treesPlanted',
            'recentBookings',
            'recentReviews',
        ));
    }
}
