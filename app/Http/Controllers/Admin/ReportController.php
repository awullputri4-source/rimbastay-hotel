<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $from = $request->query('from', now()->startOfMonth()->subMonth()->toDateString());
        $to = $request->query('to', now()->endOfMonth()->toDateString());

        $paidStatuses = ['confirmed', 'checked_in', 'checked_out'];

        $bookings = Booking::with(['user', 'cabin', 'voucher'])
            ->whereIn('status', $paidStatuses)
            ->whereDate('check_in', '>=', $from)
            ->whereDate('check_in', '<=', $to)
            ->orderBy('check_in')
            ->get();

        $totalRevenue = (int) $bookings->sum('total_price');
        $totalCabinRevenue = (int) $bookings->sum('cabin_subtotal');
        $totalAddonsRevenue = (int) $bookings->sum('addons_subtotal');
        $totalDiscount = (int) $bookings->sum('discount_amount');
        $totalNights = (int) $bookings->sum('total_nights');

        $cabinSummary = $bookings
            ->groupBy('cabin_id')
            ->map(function ($group) {
                $first = $group->first();

                return [
                    'cabin_name' => $first->cabin->name,
                    'category' => $first->cabin->category,
                    'bookings_count' => $group->count(),
                    'total_nights' => (int) $group->sum('total_nights'),
                    'revenue' => (int) $group->sum('total_price'),
                ];
            })
            ->sortByDesc('revenue')
            ->values();

        return view('admin.reports.index', compact(
            'from',
            'to',
            'bookings',
            'totalRevenue',
            'totalCabinRevenue',
            'totalAddonsRevenue',
            'totalDiscount',
            'totalNights',
            'cabinSummary',
        ));
    }
}
