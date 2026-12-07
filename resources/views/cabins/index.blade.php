@extends('layouts.app')

@section('title', 'Koleksi Kabin & Cek Ketersediaan — RimbaStay')

@section('content')
{{-- Header Banner --}}
<section class="bg-forest text-cream py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-moss">Smart Availability Search</span>
        <h1 class="font-display text-3xl sm:text-4xl font-bold mt-1.5">Koleksi Kabin RimbaStay</h1>
        <p class="text-sm text-stone-300 mt-2 max-w-2xl">
            Pilih tanggal menginap untuk otomatis menyaring unit yang benar-benar tersedia tanpa bentrok jadwal.
        </p>

        <form action="{{ route('cabins.index') }}" method="GET"
              class="mt-8 bg-white text-stone-800 rounded-2xl p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3.5 items-end shadow-lg">
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-sage mb-1">Check-In</label>
                <input type="date" name="check_in" min="{{ now()->toDateString() }}" value="{{ $checkIn }}"
                       class="w-full px-3 py-2.5 rounded-xl border border-stone-300 text-sm outline-none focus:border-forest">
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-sage mb-1">Check-Out</label>
                <input type="date" name="check_out" min="{{ now()->addDay()->toDateString() }}" value="{{ $checkOut }}"
                       class="w-full px-3 py-2.5 rounded-xl border border-stone-300 text-sm outline-none focus:border-forest">
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-sage mb-1">Tamu</label>
                <select name="guests" class="w-full px-3 py-2.5 rounded-xl border border-stone-300 text-sm bg-white outline-none focus:border-forest">
                    <option value="">Semua Kapasitas</option>
                    @for($g = 1; $g <= 4; $g++)
                        <option value="{{ $g }}" @selected($guests === $g)>Min. {{ $g }} Tamu</option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-sage mb-1">Tipe Unit</label>
                <select name="category" class="w-full px-3 py-2.5 rounded-xl border border-stone-300 text-sm bg-white outline-none focus:border-forest">
                    <option value="">Semua Tipe</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-sage mb-1">Urutkan</label>
                <select name="sort" class="w-full px-3 py-2.5 rounded-xl border border-stone-300 text-sm bg-white outline-none focus:border-forest">
                    <option value="recommended" @selected($sort === 'recommended')>Rekomendasi</option>
                    <option value="price_asc" @selected($sort === 'price_asc')>Harga Terendah</option>
                    <option value="price_desc" @selected($sort === 'price_desc')>Harga Tertinggi</option>
                    <option value="rating" @selected($sort === 'rating')>Rating Tertinggi</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 py-2.5 px-4 rounded-xl bg-forest text-cream font-semibold text-sm hover:bg-forest-light transition cursor-pointer">
                    Cari
                </button>
                <a href="{{ route('cabins.index') }}" class="py-2.5 px-3 rounded-xl border border-stone-300 text-stone-600 text-sm hover:bg-stone-100 transition">
                    Reset
                </a>
            </div>
        </form>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @if($dateError)
        <div class="mb-6 px-4 py-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-sm">
            {{ $dateError }}
        </div>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <div>
            <p class="text-sm text-stone-600">
                Menampilkan <strong class="text-forest">{{ $cabins->count() }}</strong> unit kabin
                @if($dateFilterActive)
                    yang <span class="inline-block px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 font-semibold text-xs">Tersedia</span>
                    untuk <strong>{{ \Carbon\Carbon::parse($checkIn)->translatedFormat('d M Y') }}</strong> &ndash;
                    <strong>{{ \Carbon\Carbon::parse($checkOut)->translatedFormat('d M Y') }}</strong>
                @endif
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('cabins.index', array_filter(['check_in' => $checkIn, 'check_out' => $checkOut, 'guests' => $guests ?: null])) }}"
               class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ ! $category ? 'bg-forest text-cream' : 'bg-white border border-stone-200 text-stone-600 hover:border-forest' }}">
                Semua
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('cabins.index', array_filter(['check_in' => $checkIn, 'check_out' => $checkOut, 'guests' => $guests ?: null, 'category' => $cat])) }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ $category === $cat ? 'bg-forest text-cream' : 'bg-white border border-stone-200 text-stone-600 hover:border-forest' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>
    </div>

    @if($cabins->isEmpty())
        <div class="bg-white rounded-3xl border border-stone-200 p-12 text-center">
            <h2 class="font-display text-2xl font-bold text-forest">Belum Ada Kabin yang Cocok</h2>
            <p class="text-sm text-stone-600 mt-2">Coba ubah tanggal menginap atau kurangi filter pencarian Anda.</p>
            <a href="{{ route('cabins.index') }}" class="inline-block mt-6 px-6 py-3 rounded-xl bg-forest text-cream text-sm font-semibold">
                Tampilkan Semua Kabin
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($cabins as $cabin)
                <article class="group bg-white rounded-3xl overflow-hidden border border-stone-200/80 shadow-sm hover:shadow-xl hover:shadow-forest/5 transition flex flex-col">
                    <div class="relative h-56 overflow-hidden bg-stone-200">
                        <img src="{{ $cabin->image_url }}" alt="{{ $cabin->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-cream/95 text-forest text-xs font-bold shadow-sm">
                            {{ $cabin->category }}
                        </span>
                        @if($dateFilterActive)
                            <span class="absolute bottom-3 left-4 px-2.5 py-1 rounded-full bg-emerald-600/90 text-white text-[11px] font-semibold">
                                Tersedia di tanggal pilihan
                            </span>
                        @endif
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex items-center justify-between gap-2 text-xs text-sage">
                            <span>{{ $cabin->view_type }}</span>
                            @if($cabin->reviews_count > 0)
                                <span class="font-bold text-amber-600">&#9733; {{ number_format($cabin->reviews_avg_rating, 1) }} ({{ $cabin->reviews_count }})</span>
                            @endif
                        </div>
                        <h3 class="font-display text-xl font-bold text-forest mt-1">{{ $cabin->name }}</h3>
                        <p class="text-sm text-stone-600 mt-2 line-clamp-2 flex-1">{{ $cabin->description }}</p>

                        <div class="mt-4 flex flex-wrap gap-1.5">
                            @foreach(array_slice($cabin->facilities ?? [], 0, 3) as $facility)
                                <span class="px-2.5 py-1 rounded-lg bg-cream text-stone-700 text-[11px] font-medium">{{ $facility }}</span>
                            @endforeach
                        </div>

                        <div class="mt-5 pt-4 border-t border-stone-100 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-xs text-stone-500">Maks. {{ $cabin->max_guests }} tamu &middot; {{ $cabin->size_sqm }} m&sup2;</p>
                                <p class="text-lg font-bold text-forest">Rp {{ number_format($cabin->price_per_night, 0, ',', '.') }}<span class="text-xs font-normal text-stone-500"> /malam</span></p>
                            </div>
                            <a href="{{ route('cabins.show', array_filter(['cabin' => $cabin->slug, 'check_in' => $checkIn, 'check_out' => $checkOut, 'guests' => $guests ?: null])) }}"
                               class="px-4 py-2.5 rounded-xl bg-forest text-cream text-xs font-semibold hover:bg-forest-light transition">
                                Pilih Kabin
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
