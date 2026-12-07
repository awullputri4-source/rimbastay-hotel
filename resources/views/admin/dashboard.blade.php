@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Operasional')
@section('page-subtitle', 'Ringkasan omzet, reservasi aktif, dan dampak konservasi RimbaStay.')

@section('header-actions')
    <a href="{{ route('admin.bookings.index', ['status' => 'waiting_verification']) }}"
       class="px-4 py-2 rounded-xl bg-forest text-cream text-xs font-bold hover:bg-forest-light transition">
        Cek Verifikasi ({{ $waitingVerification }})
    </a>
@endsection

@section('content')
{{-- KPI Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-white rounded-2xl p-6 border border-stone-200/80 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider text-sage">Total Omzet Terkonfirmasi</p>
        <p class="font-display text-2xl font-bold text-forest mt-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        <p class="text-xs text-stone-500 mt-1">Bulan ini: Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-stone-200/80 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider text-amber-700">Menunggu Verifikasi</p>
        <p class="font-display text-3xl font-bold text-amber-700 mt-2">{{ $waitingVerification }}</p>
        <p class="text-xs text-stone-500 mt-1">Bukti bayar perlu ditinjau</p>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-stone-200/80 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider text-teal-700">Tamu Sedang Menginap</p>
        <p class="font-display text-3xl font-bold text-teal-700 mt-2">{{ $activeCheckIns }}</p>
        <p class="text-xs text-stone-500 mt-1">Dari {{ $totalCabins }} unit kabin aktif &middot; {{ $totalGuests }} tamu</p>
    </div>

    <div class="bg-forest text-cream rounded-2xl p-6 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider text-moss">Eco-Impact RimbaStay</p>
        <p class="font-display text-3xl font-bold text-gold mt-2">{{ $treesPlanted }} Pohon</p>
        <p class="text-xs text-stone-300 mt-1">1 malam terkonfirmasi = 1 bibit pohon</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-7">
    {{-- Recent Bookings --}}
    <div class="lg:col-span-8 bg-white rounded-3xl border border-stone-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-stone-100 flex items-center justify-between">
            <h2 class="font-display text-xl font-bold text-forest">Transaksi Reservasi Terbaru</h2>
            <a href="{{ route('admin.bookings.index') }}" class="text-xs font-semibold text-forest hover:underline">Lihat Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-cream text-left text-[11px] uppercase tracking-wider text-sage">
                    <tr>
                        <th class="px-5 py-3">Kode &amp; Tamu</th>
                        <th class="px-5 py-3">Kabin</th>
                        <th class="px-5 py-3">Jadwal</th>
                        <th class="px-5 py-3 text-right">Total</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($recentBookings as $booking)
                        <tr class="hover:bg-cream/40">
                            <td class="px-5 py-3.5">
                                <p class="font-mono text-xs font-bold text-forest">{{ $booking->booking_code }}</p>
                                <p class="text-xs text-stone-600">{{ $booking->user->name }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs font-medium text-stone-700">{{ $booking->cabin->name }}</td>
                            <td class="px-5 py-3.5 text-xs text-stone-600">
                                {{ $booking->check_in->format('d/m/Y') }} &ndash; {{ $booking->check_out->format('d/m/Y') }}
                                <span class="block text-[11px] text-stone-400">{{ $booking->total_nights }} malam</span>
                            </td>
                            <td class="px-5 py-3.5 text-right text-xs font-bold text-forest">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $booking->status_badge_class }}">
                                    {{ $booking->status_label }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-stone-500">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Verified Reviews --}}
    <div class="lg:col-span-4 bg-white rounded-3xl border border-stone-200/80 shadow-sm p-6">
        <h2 class="font-display text-xl font-bold text-forest mb-4">Ulasan Tamu Terbaru</h2>
        <div class="space-y-4">
            @forelse($recentReviews as $review)
                <div class="p-4 rounded-2xl bg-cream border border-stone-200/60">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-forest">{{ $review->user->name }}</span>
                        <span class="text-gold text-xs">@for($i = 1; $i <= 5; $i++){{ $i <= $review->rating ? '★' : '☆' }}@endfor</span>
                    </div>
                    <p class="text-[11px] text-sage mt-0.5">{{ $review->cabin->name }}</p>
                    <p class="text-xs text-stone-600 mt-2 line-clamp-3">"{{ $review->comment }}"</p>
                </div>
            @empty
                <p class="text-sm text-stone-500">Belum ada ulasan tamu.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
