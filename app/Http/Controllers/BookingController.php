<?php

namespace App\Http\Controllers;

use App\Models\Addon;
use App\Models\Booking;
use App\Models\BookingAddon;
use App\Models\Cabin;
use App\Models\Voucher;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = $request->user()
            ->bookings()
            ->with(['cabin', 'bookingAddons.addon', 'voucher', 'review'])
            ->latest()
            ->get();

        $myTrees = (int) $bookings
            ->whereIn('status', ['confirmed', 'checked_in', 'checked_out'])
            ->sum('total_nights');

        return view('bookings.index', compact('bookings', 'myTrees'));
    }

    public function checkVoucher(Request $request): JsonResponse
    {
        $code = strtoupper(trim((string) $request->query('code', '')));
        $subtotal = max(0, (int) $request->query('subtotal', 0));

        if ($code === '') {
            return response()->json(['valid' => false, 'message' => 'Masukkan kode voucher terlebih dahulu.'], 422);
        }

        $voucher = Voucher::where('code', $code)->first();

        if (! $voucher || ! $voucher->isUsable()) {
            return response()->json(['valid' => false, 'message' => 'Kode voucher tidak valid, sudah kedaluwarsa, atau kuota habis.'], 404);
        }

        $discount = $voucher->calculateDiscount($subtotal);

        return response()->json([
            'valid' => true,
            'code' => $voucher->code,
            'discount_type' => $voucher->discount_type,
            'discount_value' => $voucher->discount_value,
            'discount_amount' => $discount,
            'message' => "Voucher {$voucher->code} aktif ({$voucher->formatted_value} off)!",
        ]);
    }

    public function store(Request $request, Cabin $cabin): RedirectResponse
    {
        abort_unless($cabin->is_active, 404);

        $validated = $request->validate([
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guests_count' => ['required', 'integer', 'min:1', 'max:'.$cabin->max_guests],
            'addons' => ['nullable', 'array'],
            'addons.*' => ['integer', 'exists:addons,id'],
            'voucher_code' => ['nullable', 'string', 'max:40'],
            'special_request' => ['nullable', 'string', 'max:500'],
        ]);

        $checkIn = Carbon::parse($validated['check_in'])->startOfDay();
        $checkOut = Carbon::parse($validated['check_out'])->startOfDay();
        $nights = (int) $checkIn->diffInDays($checkOut);

        if ($nights < 1 || $nights > 30) {
            return back()->withInput()->with('error', 'Durasi menginap harus antara 1 sampai 30 malam.');
        }

        if (! $cabin->isAvailableBetween($checkIn->toDateString(), $checkOut->toDateString())) {
            return back()->withInput()->with('error', 'Maaf, kabin ini sudah terpesan pada tanggal yang Anda pilih. Silakan pilih tanggal lain.');
        }

        $selectedAddons = ! empty($validated['addons'])
            ? Addon::active()->whereIn('id', $validated['addons'])->get()
            : collect();

        $cabinSubtotal = $cabin->price_per_night * $nights;
        $addonsSubtotal = 0;
        $addonRows = [];

        foreach ($selectedAddons as $addon) {
            $sub = $addon->calculateSubtotal($nights, 1);
            $addonsSubtotal += $sub;
            $addonRows[] = [
                'addon_id' => $addon->id,
                'quantity' => 1,
                'unit_price' => $addon->price,
                'subtotal' => $sub,
            ];
        }

        $grossSubtotal = $cabinSubtotal + $addonsSubtotal;
        $voucher = null;
        $discountAmount = 0;

        if (! empty($validated['voucher_code'])) {
            $code = strtoupper(trim($validated['voucher_code']));
            $voucher = Voucher::where('code', $code)->first();

            if (! $voucher || ! $voucher->isUsable()) {
                return back()->withInput()->with('error', "Kode voucher '{$code}' tidak valid atau sudah tidak berlaku.");
            }

            $discountAmount = $voucher->calculateDiscount($grossSubtotal);
        }

        $totalPrice = max(0, $grossSubtotal - $discountAmount);

        $booking = DB::transaction(function () use (
            $request,
            $cabin,
            $voucher,
            $checkIn,
            $checkOut,
            $nights,
            $validated,
            $cabinSubtotal,
            $addonsSubtotal,
            $discountAmount,
            $totalPrice,
            $addonRows
        ) {
            // Re-check inside transaction to prevent race condition
            if (! $cabin->isAvailableBetween($checkIn->toDateString(), $checkOut->toDateString())) {
                return null;
            }

            $booking = Booking::create([
                'booking_code' => Booking::generateBookingCode(),
                'user_id' => $request->user()->id,
                'cabin_id' => $cabin->id,
                'voucher_id' => $voucher?->id,
                'check_in' => $checkIn->toDateString(),
                'check_out' => $checkOut->toDateString(),
                'total_nights' => $nights,
                'guests_count' => $validated['guests_count'],
                'cabin_subtotal' => $cabinSubtotal,
                'addons_subtotal' => $addonsSubtotal,
                'discount_amount' => $discountAmount,
                'total_price' => $totalPrice,
                'special_request' => $validated['special_request'] ?? null,
                'status' => 'pending_payment',
            ]);

            foreach ($addonRows as $row) {
                BookingAddon::create([
                    'booking_id' => $booking->id,
                    ...$row,
                ]);
            }

            if ($voucher) {
                $voucher->increment('used_count');
            }

            return $booking;
        });

        if (! $booking) {
            return back()->withInput()->with('error', 'Maaf, kabin baru saja dipesan tamu lain pada tanggal tersebut.');
        }

        return redirect()->route('bookings.payment', $booking->booking_code)
            ->with('success', "Reservasi {$booking->booking_code} berhasil dibuat! Silakan unggah bukti pembayaran.");
    }

    public function payment(Request $request, Booking $booking): View
    {
        $this->authorizeOwnerOrAdmin($request, $booking);

        $booking->load(['cabin', 'bookingAddons.addon', 'voucher', 'user']);

        return view('bookings.payment', compact('booking'));
    }

    public function uploadPayment(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorizeOwnerOrAdmin($request, $booking);

        if (! in_array($booking->status, ['pending_payment', 'waiting_verification'], true)) {
            return back()->with('error', 'Status reservasi tidak memungkinkan pengunggahan bukti pembayaran lagi.');
        }

        $request->validate([
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:3072'],
        ]);

        $path = $request->file('payment_proof')->store('payments', 'public');

        $booking->update([
            'payment_proof' => $path,
            'paid_at' => now(),
            'status' => 'waiting_verification',
        ]);

        return redirect()->route('bookings.index')
            ->with('success', 'Bukti pembayaran berhasil diunggah! Admin kami akan segera memverifikasi reservasi Anda.');
    }

    public function voucher(Request $request, Booking $booking): View
    {
        $this->authorizeOwnerOrAdmin($request, $booking);

        $booking->load(['cabin', 'bookingAddons.addon', 'voucher', 'user']);

        return view('bookings.voucher', compact('booking'));
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorizeOwnerOrAdmin($request, $booking);

        if ($booking->status !== 'pending_payment') {
            return back()->with('error', 'Hanya reservasi yang belum dibayar yang dapat dibatalkan langsung.');
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()->route('bookings.index')
            ->with('success', "Reservasi {$booking->booking_code} telah dibatalkan.");
    }

    private function authorizeOwnerOrAdmin(Request $request, Booking $booking): void
    {
        if ($booking->user_id !== $request->user()->id && ! $request->user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses ke reservasi ini.');
        }
    }
}
