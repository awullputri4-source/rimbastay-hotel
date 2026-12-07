@extends('layouts.app')

@section('title', $cabin->name.' — RimbaStay Eco-Resort')

@section('content')
@php
    $addonsJson = $addons->map(fn ($a) => [
        'id' => $a->id,
        'name' => $a->name,
        'price' => $a->price,
        'pricing_type' => $a->pricing_type,
    ])->values();
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    {{-- Breadcrumb --}}
    <nav class="text-xs text-stone-500 mb-6 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-forest">Beranda</a>
        <span>/</span>
        <a href="{{ route('cabins.index') }}" class="hover:text-forest">Koleksi Kabin</a>
        <span>/</span>
        <span class="text-forest font-semibold">{{ $cabin->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        {{-- Left Column: Cabin Info & Reviews --}}
        <div class="lg:col-span-7 space-y-8">
            <div class="relative rounded-3xl overflow-hidden bg-stone-200 shadow-sm aspect-[16/10]">
                <img src="{{ $cabin->image_url }}" alt="{{ $cabin->name }}" class="w-full h-full object-cover">
                <span class="absolute top-5 left-5 px-4 py-1.5 rounded-full bg-cream/95 text-forest text-xs font-bold shadow">
                    {{ $cabin->category }}
                </span>
            </div>

            <div>
                <div class="flex flex-wrap items-center gap-3 text-xs font-semibold text-sage">
                    <span>{{ $cabin->view_type }}</span>
                    <span>&middot;</span>
                    <span>Maks. {{ $cabin->max_guests }} Tamu</span>
                    <span>&middot;</span>
                    <span>{{ $cabin->size_sqm }} m&sup2;</span>
                    @if($cabin->reviews_count > 0)
                        <span>&middot;</span>
                        <span class="text-amber-600">&#9733; {{ number_format($cabin->reviews_avg_rating, 1) }} ({{ $cabin->reviews_count }} ulasan)</span>
                    @endif
                </div>
                <h1 class="font-display text-3xl sm:text-4xl font-bold text-forest mt-2">{{ $cabin->name }}</h1>
                <p class="mt-4 text-stone-700 leading-relaxed">{{ $cabin->description }}</p>
            </div>

            {{-- Facilities --}}
            <div class="bg-white rounded-3xl p-7 border border-stone-200/80">
                <h2 class="font-display text-xl font-bold text-forest mb-4">Fasilitas Kabin</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach($cabin->facilities ?? [] as $facility)
                        <div class="flex items-center gap-2.5 text-sm text-stone-700">
                            <span class="w-2 h-2 rounded-full bg-forest-light shrink-0"></span>
                            <span>{{ $facility }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Booked Dates Info --}}
            @if($upcomingBookedRanges->isNotEmpty())
                <div class="bg-amber-50/70 rounded-2xl p-5 border border-amber-200/80">
                    <h3 class="font-sans text-xs font-bold uppercase tracking-wider text-amber-900 mb-2">Tanggal Sudah Terpesan</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($upcomingBookedRanges as $range)
                            <span class="px-3 py-1 rounded-lg bg-white border border-amber-200 text-xs font-medium text-amber-900">
                                {{ $range->check_in->translatedFormat('d M Y') }} &ndash; {{ $range->check_out->translatedFormat('d M Y') }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Verified Reviews --}}
            <div class="bg-white rounded-3xl p-7 border border-stone-200/80">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="font-display text-xl font-bold text-forest">Ulasan Tamu Terverifikasi</h2>
                    <span class="text-xs font-semibold text-sage">{{ $cabin->reviews_count }} ulasan</span>
                </div>

                @if($cabin->reviews->isEmpty())
                    <p class="text-sm text-stone-500">Belum ada ulasan untuk kabin ini. Jadilah tamu pertama yang berbagi cerita!</p>
                @else
                    <div class="space-y-5">
                        @foreach($cabin->reviews as $review)
                            <div class="pb-5 border-b border-stone-100 last:border-0 last:pb-0">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-bold text-forest">{{ $review->user->name }}</p>
                                    <span class="text-gold text-sm">
                                        @for($i = 1; $i <= 5; $i++){{ $i <= $review->rating ? '★' : '☆' }}@endfor
                                    </span>
                                </div>
                                <p class="text-xs text-stone-400 mt-0.5">{{ $review->created_at->translatedFormat('d M Y') }}</p>
                                <p class="text-sm text-stone-700 mt-2 leading-relaxed">{{ $review->comment }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Right Column: Real-Time Alpine.js Booking Calculator --}}
        <div class="lg:col-span-5 lg:sticky lg:top-24"
             x-data="{
                pricePerNight: {{ $cabin->price_per_night }},
                checkIn: '{{ old('check_in', $defaultCheckIn) }}',
                checkOut: '{{ old('check_out', $defaultCheckOut) }}',
                selectedAddons: @js(array_map('intval', old('addons', []))),
                addonsCatalog: @js($addonsJson),
                voucherCode: '{{ old('voucher_code', '') }}',
                voucherApplied: null,
                voucherMessage: '',
                voucherError: '',
                checkingVoucher: false,

                get nights() {
                    if (!this.checkIn || !this.checkOut) return 0;
                    const d1 = new Date(this.checkIn + 'T00:00:00');
                    const d2 = new Date(this.checkOut + 'T00:00:00');
                    const diff = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));
                    return diff > 0 ? diff : 0;
                },
                get cabinSubtotal() {
                    return this.nights * this.pricePerNight;
                },
                get addonsSubtotal() {
                    return this.selectedAddons.reduce((sum, id) => {
                        const item = this.addonsCatalog.find(a => a.id === Number(id));
                        if (!item) return sum;
                        const mult = item.pricing_type === 'per_night' ? Math.max(1, this.nights) : 1;
                        return sum + (item.price * mult);
                    }, 0);
                },
                get grossSubtotal() {
                    return this.cabinSubtotal + this.addonsSubtotal;
                },
                get discountAmount() {
                    if (!this.voucherApplied) return 0;
                    if (this.voucherApplied.discount_type === 'percent') {
                        return Math.round(this.grossSubtotal * (this.voucherApplied.discount_value / 100));
                    }
                    return Math.min(this.grossSubtotal, this.voucherApplied.discount_value);
                },
                get grandTotal() {
                    return Math.max(0, this.grossSubtotal - this.discountAmount);
                },
                formatRp(n) {
                    return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
                },
                async applyVoucher() {
                    this.voucherError = '';
                    this.voucherMessage = '';
                    if (!this.voucherCode.trim()) {
                        this.voucherApplied = null;
                        return;
                    }
                    this.checkingVoucher = true;
                    try {
                        const res = await fetch(`{{ route('vouchers.check') }}?code=${encodeURIComponent(this.voucherCode)}&subtotal=${this.grossSubtotal}`);
                        const data = await res.json();
                        if (res.ok && data.valid) {
                            this.voucherApplied = data;
                            this.voucherCode = data.code;
                            this.voucherMessage = data.message;
                        } else {
                            this.voucherApplied = null;
                            this.voucherError = data.message || 'Kode voucher tidak berlaku.';
                        }
                    } catch (e) {
                        this.voucherError = 'Gagal mengecek kode voucher.';
                    } finally {
                        this.checkingVoucher = false;
                    }
                }
             }">
            <div class="bg-white rounded-3xl shadow-xl shadow-forest/5 border border-stone-200/80 p-6 sm:p-8">
                <div class="flex items-baseline justify-between pb-5 border-b border-stone-100">
                    <div>
                        <span class="text-2xl font-bold text-forest">Rp {{ number_format($cabin->price_per_night, 0, ',', '.') }}</span>
                        <span class="text-xs text-stone-500">/ malam</span>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 text-[11px] font-semibold">
                        1 Malam = 1 Pohon
                    </span>
                </div>

                <form method="POST" action="{{ route('bookings.store', $cabin->slug) }}" class="mt-5 space-y-5">
                    @csrf
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-sage mb-1">Check-In</label>
                            <input type="date" name="check_in" x-model="checkIn" min="{{ now()->toDateString() }}" required
                                   class="w-full px-3 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-forest outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-sage mb-1">Check-Out</label>
                            <input type="date" name="check_out" x-model="checkOut" min="{{ now()->addDay()->toDateString() }}" required
                                   class="w-full px-3 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-forest outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-sage mb-1">Jumlah Tamu (Maks. {{ $cabin->max_guests }})</label>
                        <select name="guests_count" class="w-full px-3 py-2.5 rounded-xl border border-stone-300 text-sm bg-white focus:border-forest outline-none">
                            @for($g = 1; $g <= $cabin->max_guests; $g++)
                                <option value="{{ $g }}" @selected((int) old('guests_count', $defaultGuests) === $g)>{{ $g }} Tamu</option>
                            @endfor
                        </select>
                    </div>

                    {{-- Add-On Experiences --}}
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-sage mb-2">Tambah Pengalaman (Add-On)</label>
                        <div class="space-y-2 max-h-56 overflow-y-auto pr-1">
                            @foreach($addons as $addon)
                                <label class="flex items-start gap-3 p-3 rounded-xl border border-stone-200 hover:border-forest/40 cursor-pointer transition bg-cream/40">
                                    <input type="checkbox" name="addons[]" value="{{ $addon->id }}" x-model.number="selectedAddons"
                                           class="mt-1 rounded border-stone-300 text-forest focus:ring-forest">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-xs font-bold text-forest">{{ $addon->name }}</span>
                                            <span class="text-xs font-semibold text-stone-700 shrink-0">
                                                +Rp {{ number_format($addon->price, 0, ',', '.') }}
                                            </span>
                                        </div>
                                        <p class="text-[11px] text-stone-500">{{ $addon->pricing_label }}</p>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Voucher Code --}}
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-sage mb-1">Kode Voucher Promo (Opsional)</label>
                        <div class="flex gap-2">
                            <input type="text" name="voucher_code" x-model="voucherCode" placeholder="Contoh: RIMBA15 atau ECO200"
                                   class="flex-1 px-3 py-2.5 rounded-xl border border-stone-300 text-sm uppercase font-mono focus:border-forest outline-none">
                            <button type="button" @click="applyVoucher()" :disabled="checkingVoucher"
                                    class="px-4 py-2.5 rounded-xl bg-cream-dark hover:bg-gold/25 text-forest text-xs font-bold transition cursor-pointer">
                                <span x-show="!checkingVoucher">Cek</span>
                                <span x-show="checkingVoucher" x-cloak>...</span>
                            </button>
                        </div>
                        <p x-show="voucherMessage" x-cloak x-text="voucherMessage" class="mt-1.5 text-xs font-semibold text-emerald-700"></p>
                        <p x-show="voucherError" x-cloak x-text="voucherError" class="mt-1.5 text-xs font-semibold text-rose-600"></p>
                    </div>

                    {{-- Special Request --}}
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-sage mb-1">Permintaan Khusus (Opsional)</label>
                        <textarea name="special_request" rows="2" placeholder="Misal: waktu kedatangan, kebutuhan diet, dekorasi khusus..."
                                  class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm focus:border-forest outline-none">{{ old('special_request') }}</textarea>
                    </div>

                    {{-- Live Price Breakdown --}}
                    <div class="rounded-2xl bg-cream p-4 space-y-2 text-sm border border-stone-200/80">
                        <div class="flex justify-between text-stone-600">
                            <span>Kabin (<span x-text="nights"></span> malam)</span>
                            <span class="font-medium" x-text="formatRp(cabinSubtotal)"></span>
                        </div>
                        <div class="flex justify-between text-stone-600" x-show="addonsSubtotal > 0" x-cloak>
                            <span>Add-On Experiences</span>
                            <span class="font-medium" x-text="formatRp(addonsSubtotal)"></span>
                        </div>
                        <div class="flex justify-between text-emerald-700 font-semibold" x-show="discountAmount > 0" x-cloak>
                            <span>Diskon Voucher</span>
                            <span x-text="'- ' + formatRp(discountAmount)"></span>
                        </div>
                        <div class="pt-2.5 border-t border-stone-200 flex justify-between items-baseline">
                            <span class="font-bold text-forest">Total Estimasi</span>
                            <span class="text-xl font-bold text-forest" x-text="formatRp(grandTotal)"></span>
                        </div>
                        <p class="text-[11px] text-sage pt-1" x-show="nights > 0">
                            Reservasi ini ikut menanam <strong x-text="nights"></strong> bibit pohon baru di kawasan RimbaStay.
                        </p>
                    </div>

                    @auth
                        <button type="submit" :disabled="nights < 1"
                                class="w-full py-3.5 rounded-xl bg-forest text-cream font-bold text-sm hover:bg-forest-light disabled:opacity-50 shadow-md transition cursor-pointer">
                            Konfirmasi &amp; Lanjut Pembayaran
                        </button>
                    @else
                        <a href="{{ route('login') }}"
                           class="block w-full text-center py-3.5 rounded-xl bg-forest text-cream font-bold text-sm hover:bg-forest-light shadow-md transition">
                            Masuk untuk Memesan Kabin
                        </a>
                        <p class="text-[11px] text-center text-stone-500">
                            Belum punya akun? <a href="{{ route('register') }}" class="text-forest font-semibold underline">Daftar cepat gratis</a>
                        </p>
                    @endauth
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
