@extends('layouts.app')

@section('title', 'Pembayaran Reservasi '.$booking->booking_code.' — RimbaStay')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <a href="{{ route('bookings.index') }}" class="text-xs font-semibold text-sage hover:text-forest">&larr; Kembali ke Reservasi Saya</a>

    <div class="mt-4 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        {{-- Left: Instructions & Upload Form --}}
        <div class="lg:col-span-7 bg-white rounded-3xl border border-stone-200/80 shadow-sm p-7 space-y-6">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <span class="font-mono text-xs font-bold text-sage">{{ $booking->booking_code }}</span>
                    <h1 class="font-display text-2xl font-bold text-forest">Pembayaran &amp; Konfirmasi</h1>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $booking->status_badge_class }}">
                    {{ $booking->status_label }}
                </span>
            </div>

            <div class="rounded-2xl bg-cream p-5 border border-stone-200 space-y-3 text-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-sage">Transfer Rekening Resmi RimbaStay</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="p-3.5 rounded-xl bg-white border border-stone-200">
                        <p class="text-xs text-stone-500">Bank BCA</p>
                        <p class="font-mono text-base font-bold text-forest mt-0.5">8270-9918-4410</p>
                        <p class="text-xs text-stone-600">a.n. PT RimbaStay Eco Resort</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-white border border-stone-200">
                        <p class="text-xs text-stone-500">Bank Mandiri</p>
                        <p class="font-mono text-base font-bold text-forest mt-0.5">131-00-8845120-9</p>
                        <p class="text-xs text-stone-600">a.n. PT RimbaStay Eco Resort</p>
                    </div>
                </div>
                <p class="text-xs text-stone-500">
                    Transfer tepat sesuai total tagihan <strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong> lalu unggah bukti transfer di bawah ini agar E-Voucher Anda segera diaktifkan oleh Admin.
                </p>
            </div>

            @if($booking->payment_proof_url)
                <div class="rounded-2xl bg-blue-50 border border-blue-200 p-4 text-sm text-blue-900">
                    <p class="font-semibold">Bukti pembayaran sudah diunggah pada {{ $booking->paid_at?->translatedFormat('d M Y, H:i') }} WIB.</p>
                    <a href="{{ $booking->payment_proof_url }}" target="_blank" class="inline-block mt-2 text-xs font-bold underline">
                        Lihat File Bukti Pembayaran &rarr;
                    </a>
                </div>
            @endif

            @if(in_array($booking->status, ['pending_payment', 'waiting_verification'], true))
                <form method="POST" action="{{ route('bookings.payment.upload', $booking->booking_code) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-sage mb-1.5">
                            Unggah Bukti Transfer (JPG / PNG / WEBP / PDF, maks. 3MB)
                        </label>
                        <input type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.webp,.pdf" required
                               class="block w-full text-sm text-stone-700 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-forest file:text-cream hover:file:bg-forest-light border border-stone-300 rounded-xl p-2">
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-xl bg-forest text-cream font-bold text-sm hover:bg-forest-light shadow-md transition cursor-pointer">
                        Kirim Bukti Pembayaran
                    </button>
                </form>
            @endif
        </div>

        {{-- Right: Order Summary --}}
        <div class="lg:col-span-5 bg-white rounded-3xl border border-stone-200/80 shadow-sm p-6 space-y-4">
            <h2 class="font-display text-lg font-bold text-forest">Rincian Reservasi</h2>
            <div class="flex gap-3 items-center pb-4 border-b border-stone-100">
                <img src="{{ $booking->cabin->image_url }}" alt="{{ $booking->cabin->name }}" class="w-16 h-16 rounded-xl object-cover">
                <div>
                    <p class="font-bold text-forest text-sm">{{ $booking->cabin->name }}</p>
                    <p class="text-xs text-stone-500">{{ $booking->check_in->translatedFormat('d M Y') }} &ndash; {{ $booking->check_out->translatedFormat('d M Y') }}</p>
                    <p class="text-xs text-stone-500">{{ $booking->total_nights }} malam &middot; {{ $booking->guests_count }} tamu</p>
                </div>
            </div>

            <div class="space-y-2 text-sm">
                <div class="flex justify-between text-stone-600">
                    <span>Biaya Kabin ({{ $booking->total_nights }} malam)</span>
                    <span>Rp {{ number_format($booking->cabin_subtotal, 0, ',', '.') }}</span>
                </div>
                @foreach($booking->bookingAddons as $ba)
                    <div class="flex justify-between text-stone-600">
                        <span>{{ $ba->addon->name }}</span>
                        <span>Rp {{ number_format($ba->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
                @if($booking->discount_amount > 0)
                    <div class="flex justify-between text-emerald-700 font-semibold">
                        <span>Voucher ({{ $booking->voucher?->code }})</span>
                        <span>- Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="pt-3 border-t border-stone-200 flex justify-between items-baseline">
                    <span class="font-bold text-forest">Total Tagihan</span>
                    <span class="text-xl font-bold text-forest">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
