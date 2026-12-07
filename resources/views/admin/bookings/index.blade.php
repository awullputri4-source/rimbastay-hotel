@extends('layouts.admin')

@section('title', 'Manajemen Transaksi Booking')
@section('page-title', 'Transaksi Reservasi')
@section('page-subtitle', 'Verifikasi bukti transfer tamu, konfirmasi reservasi, dan kelola Check-In / Check-Out.')

@section('content')
{{-- Filter Bar --}}
<form method="GET" action="{{ route('admin.bookings.index') }}" class="bg-white rounded-2xl border border-stone-200/80 p-4 mb-6 flex flex-wrap items-center gap-3">
    <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode booking, nama tamu, atau kabin..."
           class="flex-1 min-w-[220px] px-4 py-2.5 rounded-xl border border-stone-300 text-sm outline-none focus:border-forest">
    <select name="status" class="px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white outline-none focus:border-forest">
        <option value="">Semua Status</option>
        @foreach(\App\Models\Booking::STATUSES as $key => $label)
            <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
        @endforeach
    </select>
    <button type="submit" class="px-5 py-2.5 rounded-xl bg-forest text-cream text-xs font-bold hover:bg-forest-light cursor-pointer">
        Filter
    </button>
    <a href="{{ route('admin.bookings.index') }}" class="px-4 py-2.5 rounded-xl border border-stone-300 text-stone-600 text-xs font-semibold hover:bg-stone-50">
        Reset
    </a>
</form>

<div class="bg-white rounded-3xl border border-stone-200/80 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-cream text-left text-[11px] uppercase tracking-wider text-sage">
                <tr>
                    <th class="px-5 py-3.5">Booking &amp; Tamu</th>
                    <th class="px-5 py-3.5">Kabin &amp; Jadwal</th>
                    <th class="px-5 py-3.5">Total &amp; Bukti</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Kelola Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($bookings as $booking)
                    <tr class="hover:bg-cream/40 align-top">
                        <td class="px-5 py-4">
                            <p class="font-mono text-xs font-bold text-forest">{{ $booking->booking_code }}</p>
                            <p class="font-semibold text-stone-800 mt-0.5">{{ $booking->user->name }}</p>
                            <p class="text-xs text-stone-500">{{ $booking->user->phone ?? $booking->user->email }}</p>
                            @if($booking->special_request)
                                <p class="text-[11px] text-amber-800 mt-1 italic">"{{ $booking->special_request }}"</p>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-bold text-forest">{{ $booking->cabin->name }}</p>
                            <p class="text-xs text-stone-600 mt-0.5">
                                {{ $booking->check_in->translatedFormat('d M Y') }} &ndash; {{ $booking->check_out->translatedFormat('d M Y') }}
                            </p>
                            <p class="text-xs text-stone-500">{{ $booking->total_nights }} malam &middot; {{ $booking->guests_count }} tamu</p>
                            @if($booking->bookingAddons->isNotEmpty())
                                <div class="mt-1.5 flex flex-wrap gap-1">
                                    @foreach($booking->bookingAddons as $ba)
                                        <span class="px-2 py-0.5 rounded bg-stone-100 text-[10px] text-stone-700">+ {{ $ba->addon->name }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-bold text-forest">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                            @if($booking->voucher)
                                <p class="text-[11px] text-emerald-700">Voucher: {{ $booking->voucher->code }}</p>
                            @endif
                            <div class="mt-1.5 flex flex-col gap-1">
                                @if($booking->payment_proof_url)
                                    <a href="{{ $booking->payment_proof_url }}" target="_blank" class="text-xs font-semibold text-blue-700 hover:underline">
                                        Lihat Bukti Bayar &rarr;
                                    </a>
                                @else
                                    <span class="text-[11px] text-stone-400">Belum upload bukti</span>
                                @endif
                                <a href="{{ route('bookings.voucher', $booking->booking_code) }}" class="text-xs font-semibold text-sage hover:text-forest">
                                    Buka E-Voucher &rarr;
                                </a>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $booking->status_badge_class }}">
                                {{ $booking->status_label }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="inline-flex flex-col items-end gap-2">
                                @csrf
                                @method('PATCH')
                                <div class="flex items-center gap-1.5">
                                    <select name="status" class="px-2.5 py-1.5 rounded-lg border border-stone-300 text-xs bg-white outline-none focus:border-forest">
                                        @foreach(\App\Models\Booking::STATUSES as $key => $label)
                                            <option value="{{ $key }}" @selected($booking->status === $key)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-forest text-cream text-xs font-bold hover:bg-forest-light cursor-pointer">
                                        Simpan
                                    </button>
                                </div>
                                <input type="text" name="admin_notes" value="{{ $booking->admin_notes }}" placeholder="Catatan opsional..."
                                       class="w-48 px-2.5 py-1 rounded-lg border border-stone-200 text-[11px] outline-none focus:border-forest">
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-stone-500">Tidak ada data booking yang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($bookings->hasPages())
        <div class="px-6 py-4 border-t border-stone-100">
            {{ $bookings->links() }}
        </div>
    @endif
</div>
@endsection
