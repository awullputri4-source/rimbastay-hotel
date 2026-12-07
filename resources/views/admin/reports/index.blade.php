@extends('layouts.admin')

@section('title', 'Laporan Transaksi & Omzet')
@section('page-title', 'Laporan Transaksi & Pendapatan')
@section('page-subtitle', 'Rekap pemasukan terkonfirmasi, performa per kabin, dan kontribusi Eco-Impact.')

@section('header-actions')
    <button onclick="window.print()" class="px-4 py-2.5 rounded-xl bg-forest text-cream text-xs font-bold hover:bg-forest-light shadow-sm cursor-pointer">
        Cetak Laporan
    </button>
@endsection

@section('content')
{{-- Filter Date Range --}}
<form method="GET" action="{{ route('admin.reports.index') }}" class="no-print bg-white rounded-2xl border border-stone-200/80 p-4 mb-6 flex flex-wrap items-end gap-4">
    <div>
        <label class="block text-[11px] font-bold uppercase tracking-wider text-sage mb-1">Dari Tanggal Check-In</label>
        <input type="date" name="from" value="{{ $from }}" class="px-3.5 py-2 rounded-xl border border-stone-300 text-sm outline-none focus:border-forest">
    </div>
    <div>
        <label class="block text-[11px] font-bold uppercase tracking-wider text-sage mb-1">Sampai Tanggal Check-In</label>
        <input type="date" name="to" value="{{ $to }}" class="px-3.5 py-2 rounded-xl border border-stone-300 text-sm outline-none focus:border-forest">
    </div>
    <button type="submit" class="px-5 py-2.5 rounded-xl bg-forest text-cream text-xs font-bold hover:bg-forest-light cursor-pointer">
        Tampilkan Periode
    </button>
</form>

{{-- Print Header --}}
<div class="hidden print:block mb-6 pb-4 border-b border-stone-300">
    <h1 class="font-display text-2xl font-bold">Laporan Pendapatan RimbaStay Eco-Resort</h1>
    <p class="text-xs text-stone-600">Periode Check-In: {{ \Carbon\Carbon::parse($from)->translatedFormat('d M Y') }} s/d {{ \Carbon\Carbon::parse($to)->translatedFormat('d M Y') }}</p>
</div>

{{-- Summary Metrics --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="print-card bg-white rounded-2xl p-5 border border-stone-200/80">
        <p class="text-xs font-bold uppercase tracking-wider text-sage">Total Pendapatan Bersih</p>
        <p class="font-display text-2xl font-bold text-forest mt-1.5">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        <p class="text-xs text-stone-500 mt-1">{{ $bookings->count() }} transaksi terkonfirmasi</p>
    </div>
    <div class="print-card bg-white rounded-2xl p-5 border border-stone-200/80">
        <p class="text-xs font-bold uppercase tracking-wider text-sage">Pendapatan Kabin</p>
        <p class="font-display text-2xl font-bold text-forest mt-1.5">Rp {{ number_format($totalCabinRevenue, 0, ',', '.') }}</p>
        <p class="text-xs text-stone-500 mt-1">Total {{ $totalNights }} malam menginap</p>
    </div>
    <div class="print-card bg-white rounded-2xl p-5 border border-stone-200/80">
        <p class="text-xs font-bold uppercase tracking-wider text-sage">Pendapatan Add-On</p>
        <p class="font-display text-2xl font-bold text-forest mt-1.5">Rp {{ number_format($totalAddonsRevenue, 0, ',', '.') }}</p>
        <p class="text-xs text-stone-500 mt-1">Diskon voucher: Rp {{ number_format($totalDiscount, 0, ',', '.') }}</p>
    </div>
    <div class="print-card bg-forest text-cream rounded-2xl p-5">
        <p class="text-xs font-bold uppercase tracking-wider text-moss">Pohon Ditanam Periode Ini</p>
        <p class="font-display text-2xl font-bold text-gold mt-1.5">{{ $totalNights }} Pohon</p>
        <p class="text-xs text-stone-300 mt-1">Program konservasi RimbaStay</p>
    </div>
</div>

{{-- Per-Cabin Summary --}}
<div class="print-card bg-white rounded-3xl border border-stone-200/80 shadow-sm overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-stone-100">
        <h2 class="font-display text-lg font-bold text-forest">Ringkasan Performa Per Kabin</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-cream text-left text-[11px] uppercase tracking-wider text-sage">
                <tr>
                    <th class="px-5 py-3">Unit Kabin</th>
                    <th class="px-5 py-3">Kategori</th>
                    <th class="px-5 py-3 text-center">Jumlah Booking</th>
                    <th class="px-5 py-3 text-center">Total Malam</th>
                    <th class="px-5 py-3 text-right">Total Pendapatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($cabinSummary as $row)
                    <tr>
                        <td class="px-5 py-3.5 font-bold text-forest">{{ $row['cabin_name'] }}</td>
                        <td class="px-5 py-3.5 text-xs text-stone-600">{{ $row['category'] }}</td>
                        <td class="px-5 py-3.5 text-center">{{ $row['bookings_count'] }}</td>
                        <td class="px-5 py-3.5 text-center">{{ $row['total_nights'] }} malam</td>
                        <td class="px-5 py-3.5 text-right font-bold text-forest">Rp {{ number_format($row['revenue'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-stone-500">Belum ada transaksi pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Detailed Transactions --}}
<div class="print-card bg-white rounded-3xl border border-stone-200/80 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-stone-100">
        <h2 class="font-display text-lg font-bold text-forest">Rincian Daftar Transaksi</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-cream text-left text-[11px] uppercase tracking-wider text-sage">
                <tr>
                    <th class="px-5 py-3">Kode Booking</th>
                    <th class="px-5 py-3">Tamu</th>
                    <th class="px-5 py-3">Kabin</th>
                    <th class="px-5 py-3">Check-In / Out</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Total Bayar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($bookings as $b)
                    <tr>
                        <td class="px-5 py-3 font-mono text-xs font-bold text-forest">{{ $b->booking_code }}</td>
                        <td class="px-5 py-3 text-xs">{{ $b->user->name }}</td>
                        <td class="px-5 py-3 text-xs font-medium">{{ $b->cabin->name }}</td>
                        <td class="px-5 py-3 text-xs text-stone-600">{{ $b->check_in->format('d/m/Y') }} &ndash; {{ $b->check_out->format('d/m/Y') }} ({{ $b->total_nights }}m)</td>
                        <td class="px-5 py-3 text-xs">{{ $b->status_label }}</td>
                        <td class="px-5 py-3 text-right font-bold text-forest">Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-stone-500">Tidak ada data transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
