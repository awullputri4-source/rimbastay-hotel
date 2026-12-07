@extends('layouts.app')

@section('title', 'RimbaStay — Boutique Eco-Resort & Glamping Cabin')

@section('content')
{{-- Hero Section --}}
<section class="relative overflow-hidden bg-forest-dark text-cream">
    <div class="absolute inset-0">
        <img src="{{ asset('images/cabins/hero-resort.jpg') }}" alt="RimbaStay Eco-Resort" class="w-full h-full object-cover opacity-45">
        <div class="absolute inset-0 bg-gradient-to-b from-forest-dark/70 via-forest-dark/45 to-forest-dark/90"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-28 sm:pt-28 sm:pb-36">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-gold/20 border border-gold/40 text-gold text-xs font-semibold uppercase tracking-[0.18em] mb-6">
                Boutique Eco-Resort &amp; Glamping Experience
            </span>
            <h1 class="font-display text-4xl sm:text-6xl font-bold leading-[1.1] tracking-tight text-cream">
                Bangun di Pelukan Hutan, Menginap dengan Hati Tenang.
            </h1>
            <p class="mt-6 text-base sm:text-lg text-stone-200/90 leading-relaxed max-w-2xl">
                Temukan ketenangan di kabin kayu modern, kubah tepi danau, hingga vila bambu berkelanjutan. Setiap malam menginap Anda turut menanam 1 pohon baru untuk kelestarian hutan Nusantara.
            </p>
            <div class="mt-8 flex flex-wrap items-center gap-4">
                <a href="{{ route('cabins.index') }}" class="px-6 py-3.5 rounded-xl bg-gold text-forest-dark font-bold text-sm hover:bg-gold/90 shadow-lg transition">
                    Jelajahi Semua Kabin
                </a>
                <a href="#eco-impact" class="px-6 py-3.5 rounded-xl bg-white/10 border border-white/25 text-cream font-semibold text-sm hover:bg-white/20 backdrop-blur-sm transition">
                    Lihat Dampak Eco-Impact
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Floating Smart Availability Search Bar --}}
<section class="relative z-20 -mt-14 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <form action="{{ route('cabins.index') }}" method="GET"
          class="bg-white rounded-3xl shadow-xl shadow-forest/10 border border-stone-200/80 p-5 sm:p-7 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
        <div>
            <label for="hero_check_in" class="block text-xs font-bold uppercase tracking-wider text-sage mb-1.5">Check-In</label>
            <input type="date" id="hero_check_in" name="check_in"
                   min="{{ now()->toDateString() }}"
                   value="{{ now()->addDays(2)->toDateString() }}"
                   class="w-full px-3.5 py-3 rounded-xl border border-stone-300 text-sm focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none">
        </div>
        <div>
            <label for="hero_check_out" class="block text-xs font-bold uppercase tracking-wider text-sage mb-1.5">Check-Out</label>
            <input type="date" id="hero_check_out" name="check_out"
                   min="{{ now()->addDay()->toDateString() }}"
                   value="{{ now()->addDays(4)->toDateString() }}"
                   class="w-full px-3.5 py-3 rounded-xl border border-stone-300 text-sm focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none">
        </div>
        <div>
            <label for="hero_guests" class="block text-xs font-bold uppercase tracking-wider text-sage mb-1.5">Jumlah Tamu</label>
            <select id="hero_guests" name="guests" class="w-full px-3.5 py-3 rounded-xl border border-stone-300 text-sm focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none bg-white">
                <option value="1">1 Tamu</option>
                <option value="2" selected>2 Tamu</option>
                <option value="3">3 Tamu</option>
                <option value="4">4 Tamu</option>
            </select>
        </div>
        <div>
            <label for="hero_category" class="block text-xs font-bold uppercase tracking-wider text-sage mb-1.5">Tipe Unit</label>
            <select id="hero_category" name="category" class="w-full px-3.5 py-3 rounded-xl border border-stone-300 text-sm focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none bg-white">
                <option value="">Semua Tipe</option>
                <option value="Forest Cabin">Forest Cabin</option>
                <option value="Lake Dome">Lake Dome</option>
                <option value="Treehouse Suite">Treehouse Suite</option>
                <option value="Bamboo Villa">Bamboo Villa</option>
            </select>
        </div>
        <div>
            <button type="submit" class="w-full py-3.5 px-5 rounded-xl bg-forest text-cream font-semibold text-sm hover:bg-forest-light shadow-md transition cursor-pointer">
                Cek Ketersediaan
            </button>
        </div>
    </form>
</section>

{{-- Eco-Impact Counter Strip --}}
<section id="eco-impact" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
    <div class="bg-forest rounded-3xl p-8 sm:p-10 text-cream grid grid-cols-1 lg:grid-cols-4 gap-8 items-center">
        <div class="lg:col-span-2">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-moss">Program 1 Malam = 1 Pohon</span>
            <h2 class="font-display text-2xl sm:text-3xl font-bold mt-2">Jejak Hijau Tamu RimbaStay</h2>
            <p class="text-sm text-stone-300 mt-2 leading-relaxed">
                Setiap reservasi terkonfirmasi secara otomatis menyumbangkan bibit pohon endemik yang ditanam bersama komunitas hutan lokal.
            </p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-2 gap-4 lg:col-span-2">
            <div class="rounded-2xl bg-white/10 border border-white/15 p-5">
                <p class="text-3xl sm:text-4xl font-display font-bold text-gold">{{ number_format($treesPlanted) }}</p>
                <p class="text-xs text-stone-200 mt-1">Pohon Ditanam (Malam Terkonfirmasi)</p>
            </div>
            <div class="rounded-2xl bg-white/10 border border-white/15 p-5">
                <p class="text-3xl sm:text-4xl font-display font-bold text-moss">{{ $avgRating }} <span class="text-lg">/ 5</span></p>
                <p class="text-xs text-stone-200 mt-1">Rating Ulasan Tamu ({{ $totalHappyGuests }} Reservasi)</p>
            </div>
        </div>
    </div>
</section>

{{-- Featured Cabins --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-20">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
        <div>
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-sage">Kurasi Penginapan</span>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-forest mt-1.5">Koleksi Kabin &amp; Vila Alam</h2>
        </div>
        <a href="{{ route('cabins.index') }}" class="text-sm font-semibold text-forest hover:text-forest-light inline-flex items-center gap-1.5">
            Lihat Semua Unit &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
        @foreach($featuredCabins as $cabin)
            <article class="group bg-white rounded-3xl overflow-hidden border border-stone-200/80 shadow-sm hover:shadow-xl hover:shadow-forest/5 transition flex flex-col">
                <div class="relative h-60 overflow-hidden bg-stone-200">
                    <img src="{{ $cabin->image_url }}" alt="{{ $cabin->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-cream/95 backdrop-blur-sm text-forest text-xs font-bold shadow-sm">
                        {{ $cabin->category }}
                    </span>
                    @if($cabin->reviews_count > 0)
                        <span class="absolute top-4 right-4 px-2.5 py-1 rounded-full bg-forest-dark/85 text-gold text-xs font-bold backdrop-blur-sm">
                            &#9733; {{ number_format($cabin->reviews_avg_rating, 1) }}
                        </span>
                    @endif
                </div>
                <div class="p-6 flex-1 flex flex-col">
                    <p class="text-xs font-medium text-sage">{{ $cabin->view_type }}</p>
                    <h3 class="font-display text-xl font-bold text-forest mt-1">{{ $cabin->name }}</h3>
                    <p class="text-sm text-stone-600 mt-2 line-clamp-2 flex-1">{{ $cabin->description }}</p>

                    <div class="mt-4 pt-4 border-t border-stone-100 flex items-center justify-between text-xs text-stone-500">
                        <span>Maks. {{ $cabin->max_guests }} Tamu</span>
                        <span>{{ $cabin->size_sqm }} m&sup2;</span>
                        <span>{{ count($cabin->facilities ?? []) }} Fasilitas</span>
                    </div>

                    <div class="mt-5 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs text-stone-500">Mulai dari</p>
                            <p class="text-lg font-bold text-forest">Rp {{ number_format($cabin->price_per_night, 0, ',', '.') }}<span class="text-xs font-normal text-stone-500"> /malam</span></p>
                        </div>
                        <a href="{{ route('cabins.show', $cabin->slug) }}"
                           class="px-4 py-2.5 rounded-xl bg-forest text-cream text-xs font-semibold hover:bg-forest-light transition">
                            Detail &amp; Pesan
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>

{{-- Add-On Experiences --}}
<section id="experiences" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-24">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-sage">Sempurnakan Momen Anda</span>
        <h2 class="font-display text-3xl sm:text-4xl font-bold text-forest mt-1.5">Add-On Experiences Pilihan</h2>
        <p class="text-sm text-stone-600 mt-2">Tambahkan pengalaman spesial langsung saat reservasi kabin dengan kalkulasi otomatis.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($addons as $addon)
            <div class="bg-white rounded-2xl p-6 border border-stone-200/80 shadow-sm hover:border-gold/60 transition flex flex-col">
                <div class="w-11 h-11 rounded-xl bg-cream-dark text-forest flex items-center justify-center font-display font-bold text-lg mb-4">
                    &#10022;
                </div>
                <h3 class="font-display text-lg font-bold text-forest">{{ $addon->name }}</h3>
                <p class="text-sm text-stone-600 mt-2 flex-1">{{ $addon->description }}</p>
                <p class="mt-4 pt-4 border-t border-stone-100 text-sm font-bold text-forest">
                    Rp {{ number_format($addon->price, 0, ',', '.') }}
                    <span class="text-xs font-normal text-stone-500">{{ $addon->pricing_label }}</span>
                </p>
            </div>
        @endforeach
    </div>
</section>

{{-- Promo Voucher Banner --}}
@if($activeVoucher)
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-20">
    <div class="rounded-3xl bg-gradient-to-r from-bark via-forest-dark to-forest p-8 sm:p-12 text-cream flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-gold/25 text-gold text-xs font-bold uppercase tracking-wider mb-3">Penawaran Khusus</span>
            <h2 class="font-display text-2xl sm:text-3xl font-bold">Hemat {{ $activeVoucher->formatted_value }} untuk Staycation Alam Anda</h2>
            <p class="text-sm text-stone-300 mt-1.5">{{ $activeVoucher->description }}</p>
        </div>
        <div class="flex items-center gap-4 shrink-0">
            <div class="px-5 py-3 rounded-2xl border-2 border-dashed border-gold bg-white/10 text-center">
                <span class="block text-[10px] uppercase tracking-widest text-stone-300">Kode Promo</span>
                <span class="font-mono text-xl font-bold tracking-widest text-gold">{{ $activeVoucher->code }}</span>
            </div>
            <a href="{{ route('cabins.index') }}" class="px-5 py-3.5 rounded-xl bg-gold text-forest-dark font-bold text-sm hover:bg-gold/90 transition">
                Gunakan
            </a>
        </div>
    </div>
</section>
@endif

{{-- Verified Guest Reviews --}}
@if($reviews->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-24">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-sage">Ulasan Terverifikasi</span>
        <h2 class="font-display text-3xl sm:text-4xl font-bold text-forest mt-1.5">Cerita dari Tamu Kami</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($reviews as $review)
            <div class="bg-white rounded-3xl p-7 border border-stone-200/80 shadow-sm flex flex-col">
                <div class="flex items-center gap-1 text-gold text-sm mb-3">
                    @for($i = 1; $i <= 5; $i++)
                        <span>{{ $i <= $review->rating ? '★' : '☆' }}</span>
                    @endfor
                </div>
                <p class="text-sm text-stone-700 leading-relaxed flex-1 italic">"{{ $review->comment }}"</p>
                <div class="mt-5 pt-4 border-t border-stone-100 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-bold text-forest">{{ $review->user->name }}</p>
                        <p class="text-xs text-stone-500">{{ $review->cabin->name }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 text-[11px] font-semibold">Tamu Terverifikasi</span>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif
@endsection
