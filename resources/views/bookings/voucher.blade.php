@extends('layouts.app')

@section('title', 'E-Voucher '.$booking->booking_code.' — RimbaStay')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="no-print flex items-center justify-between gap-4 mb-6">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.index') : route('bookings.index') }}" class="text-xs font-semibold text-sage hover:text-forest">
            &larr; Kembali
        </a>
        <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-forest text-cream text-xs font-bold hover:bg-forest-light shadow-sm transition cursor-pointer">
            Cetak / Simpan PDF E-Voucher
        </button>
    </div>

    {{-- Printable Eco-Resort E-Voucher Card --}}
    <div class="print-card bg-white rounded-3xl shadow-xl border border-stone-200 overflow-hidden">
        {{-- Top Header --}}
        <div class="bg-forest text-cream p-7 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-[11px] uppercase tracking-[0.25em] text-gold font-bold">Official Eco-Resort Check-In Pass</p>
                <h1 class="font-display text-3xl font-bold mt-1">RimbaStay E-Voucher</h1>
                <p class="text-xs text-stone-300 mt-1">Jl. Lembah Pinus No. 88 &middot; Check-In 14:00 WIB &middot; Check-Out 12:00 WIB</p>
            </div>
            <div class="text-left sm:text-right">
                <span class="text-[10px] uppercase tracking-widest text-stone-300 block">Kode Booking</span>
                <span class="font-mono text-2xl font-bold text-gold tracking-wider">{{ $booking->booking_code }}</span>
                <div class="mt-1">
                    <span class="inline-block px-3 py-0.5 rounded-full text-[11px] font-bold bg-white/15 text-cream">
                        {{ $booking->status_label }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Body --}}
        <div class="p-7 sm:p-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 items-center pb-6 border-b border-dashed border-stone-300">
                <div class="sm:col-span-2 space-y-3">
                    <div>
                        <span class="text-[11px] uppercase tracking-wider text-stone-400 font-bold">Nama Tamu</span>
                        <p class="text-lg font-bold text-forest">{{ $booking->user->name }}</p>
                        <p class="text-xs text-stone-500">{{ $booking->user->email }} &middot; {{ $booking->user->phone ?? '-' }}</p>
                    </div>
                    <div>
                        <span class="text-[11px] uppercase tracking-wider text-stone-400 font-bold">Unit Pilihan</span>
                        <p class="text-base font-bold text-forest">{{ $booking->cabin->name }} <span class="font-normal text-stone-500">({{ $booking->cabin->category }})</span></p>
                        <p class="text-xs text-stone-500">{{ $booking->cabin->view_type }} &middot; Maks. {{ $booking->cabin->max_guests }} Tamu</p>
                    </div>
                </div>
                <div class="flex flex-col items-center justify-center p-3 rounded-2xl bg-cream border border-stone-200">
                    <div data-qr-text="RIMBASTAY|{{ $booking->booking_code }}|{{ $booking->user->name }}|{{ $booking->check_in->toDateString() }}" class="w-32 h-32 flex items-center justify-center"></div>
                    <span class="text-[10px] font-mono text-stone-500 mt-1">Scan saat Check-In</span>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                <div class="p-3.5 rounded-2xl bg-cream">
                    <span class="text-[11px] uppercase text-stone-500 block">Check-In</span>
                    <strong class="text-forest">{{ $booking->check_in->translatedFormat('d M Y') }}</strong>
                    <span class="text-[11px] text-stone-500 block">Mulai 14:00 WIB</span>
                </div>
                <div class="p-3.5 rounded-2xl bg-cream">
                    <span class="text-[11px] uppercase text-stone-500 block">Check-Out</span>
                    <strong class="text-forest">{{ $booking->check_out->translatedFormat('d M Y') }}</strong>
                    <span class="text-[11px] text-stone-500 block">Hingga 12:00 WIB</span>
                </div>
                <div class="p-3.5 rounded-2xl bg-cream">
                    <span class="text-[11px] uppercase text-stone-500 block">Durasi</span>
                    <strong class="text-forest">{{ $booking->total_nights }} Malam</strong>
                </div>
                <div class="p-3.5 rounded-2xl bg-cream">
                    <span class="text-[11px] uppercase text-stone-500 block">Jumlah Tamu</span>
                    <strong class="text-forest">{{ $booking->guests_count }} Orang</strong>
                </div>
            </div>

            {{-- Invoice Breakdown --}}
            <div>
                <h2 class="font-sans text-xs font-bold uppercase tracking-wider text-sage mb-3">Rincian Pembayaran</h2>
                <div class="rounded-2xl border border-stone-200 overflow-hidden text-sm">
                    <table class="w-full">
                        <tbody class="divide-y divide-stone-100">
                            <tr>
                                <td class="px-4 py-3 text-stone-700">{{ $booking->cabin->name }} ({{ $booking->total_nights }} malam)</td>
                                <td class="px-4 py-3 text-right font-semibold text-stone-800">Rp {{ number_format($booking->cabin_subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @foreach($booking->bookingAddons as $ba)
                                <tr>
                                    <td class="px-4 py-3 text-stone-700">Add-On: {{ $ba->addon->name }}</td>
                                    <td class="px-4 py-3 text-right font-semibold text-stone-800">Rp {{ number_format($ba->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                            @if($booking->discount_amount > 0)
                                <tr class="bg-emerald-50/50">
                                    <td class="px-4 py-3 text-emerald-800 font-medium">Potongan Voucher ({{ $booking->voucher?->code }})</td>
                                    <td class="px-4 py-3 text-right font-semibold text-emerald-800">- Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</td>
                                </tr>
                            @endif
                            <tr class="bg-cream font-bold">
                                <td class="px-4 py-3.5 text-forest">Total Dibayarkan</td>
                                <td class="px-4 py-3.5 text-right text-lg text-forest">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            @if($booking->special_request)
                <div class="text-xs text-stone-600 bg-stone-50 rounded-xl p-3.5 border border-stone-200">
                    <strong>Permintaan Khusus:</strong> {{ $booking->special_request }}
                </div>
            @endif

            {{-- Eco-Impact Certificate --}}
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-800">Sertifikat Kontribusi Eco-Impact</p>
                    <p class="text-sm text-emerald-950 mt-0.5">
                        Terima kasih! Menginap selama <strong>{{ $booking->total_nights }} malam</strong> ini berkontribusi menanam <strong>{{ $booking->total_nights }} bibit pohon endemik</strong> di kawasan konservasi RimbaStay.
                    </p>
                </div>
                <span class="text-2xl font-display font-bold text-emerald-800 shrink-0">{{ $booking->total_nights }} Pohon</span>
            </div>
        </div>
    </div>
</div>
@endsection
