@extends('layouts.app')

@section('title', 'Reservasi Saya — RimbaStay')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12" x-data="{ reviewBookingCode: null, reviewCabinName: '' }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-sage">Dashboard Tamu</span>
            <h1 class="font-display text-3xl font-bold text-forest mt-1">Riwayat Reservasi Saya</h1>
        </div>
        <div class="flex items-center gap-3">
            <div class="px-4 py-2.5 rounded-2xl bg-forest text-cream text-xs font-semibold">
                Kontribusi Eco-Impact Anda: <span class="text-gold font-bold">{{ $myTrees }} Pohon</span>
            </div>
            <a href="{{ route('cabins.index') }}" class="px-4 py-2.5 rounded-xl bg-gold text-forest-dark text-xs font-bold hover:bg-gold/90 transition">
                + Pesan Kabin Baru
            </a>
        </div>
    </div>

    @if($bookings->isEmpty())
        <div class="bg-white rounded-3xl border border-stone-200 p-14 text-center">
            <h2 class="font-display text-2xl font-bold text-forest">Belum Ada Reservasi</h2>
            <p class="text-sm text-stone-600 mt-2">Mulai petualangan eco-glamping pertama Anda bersama RimbaStay.</p>
            <a href="{{ route('cabins.index') }}" class="inline-block mt-6 px-6 py-3 rounded-xl bg-forest text-cream text-sm font-semibold">
                Jelajahi Koleksi Kabin
            </a>
        </div>
    @else
        <div class="space-y-5">
            @foreach($bookings as $booking)
                <div class="bg-white rounded-3xl border border-stone-200/80 shadow-sm p-6 flex flex-col lg:flex-row gap-6">
                    <div class="w-full lg:w-52 h-40 rounded-2xl overflow-hidden bg-stone-200 shrink-0">
                        <img src="{{ $booking->cabin->image_url }}" alt="{{ $booking->cabin->name }}" class="w-full h-full object-cover">
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <span class="font-mono text-xs font-bold text-sage">{{ $booking->booking_code }}</span>
                                <h2 class="font-display text-xl font-bold text-forest">{{ $booking->cabin->name }}</h2>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $booking->status_badge_class }}">
                                {{ $booking->status_label }}
                            </span>
                        </div>

                        <div class="mt-3 grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs bg-cream rounded-2xl p-3.5">
                            <div>
                                <span class="text-stone-500 block">Check-In</span>
                                <strong class="text-forest">{{ $booking->check_in->translatedFormat('d M Y') }}</strong>
                            </div>
                            <div>
                                <span class="text-stone-500 block">Check-Out</span>
                                <strong class="text-forest">{{ $booking->check_out->translatedFormat('d M Y') }}</strong>
                            </div>
                            <div>
                                <span class="text-stone-500 block">Durasi &amp; Tamu</span>
                                <strong class="text-forest">{{ $booking->total_nights }} Malam &middot; {{ $booking->guests_count }} Tamu</strong>
                            </div>
                            <div>
                                <span class="text-stone-500 block">Total Bayar</span>
                                <strong class="text-forest">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>
                            </div>
                        </div>

                        @if($booking->bookingAddons->isNotEmpty())
                            <div class="mt-3 flex flex-wrap gap-1.5">
                                @foreach($booking->bookingAddons as $ba)
                                    <span class="px-2.5 py-1 rounded-lg bg-stone-100 text-stone-700 text-[11px] font-medium">
                                        + {{ $ba->addon->name }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        @if($booking->admin_notes)
                            <p class="mt-3 text-xs text-amber-800 bg-amber-50 border border-amber-200 rounded-xl px-3 py-2">
                                <strong>Catatan Admin:</strong> {{ $booking->admin_notes }}
                            </p>
                        @endif

                        <div class="mt-4 pt-4 border-t border-stone-100 flex flex-wrap items-center gap-2.5">
                            @if($booking->status === 'pending_payment')
                                <a href="{{ route('bookings.payment', $booking->booking_code) }}"
                                   class="px-4 py-2 rounded-xl bg-forest text-cream text-xs font-semibold hover:bg-forest-light transition">
                                    Bayar &amp; Upload Bukti
                                </a>
                                <form method="POST" action="{{ route('bookings.cancel', $booking->booking_code) }}" onsubmit="return confirm('Batalkan reservasi ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-4 py-2 rounded-xl border border-rose-200 text-rose-700 text-xs font-semibold hover:bg-rose-50 transition cursor-pointer">
                                        Batalkan
                                    </button>
                                </form>
                            @elseif($booking->status === 'waiting_verification')
                                <a href="{{ route('bookings.payment', $booking->booking_code) }}"
                                   class="px-4 py-2 rounded-xl border border-stone-300 text-stone-700 text-xs font-semibold hover:bg-stone-50 transition">
                                    Lihat / Ganti Bukti Bayar
                                </a>
                            @endif

                            @if(in_array($booking->status, ['confirmed', 'checked_in', 'checked_out'], true))
                                <a href="{{ route('bookings.voucher', $booking->booking_code) }}"
                                   class="px-4 py-2 rounded-xl bg-gold/20 border border-gold/40 text-bark text-xs font-bold hover:bg-gold/30 transition">
                                    Lihat &amp; Cetak E-Voucher
                                </a>
                            @endif

                            @if($booking->status === 'checked_out' && ! $booking->review)
                                <button type="button"
                                        @click="reviewBookingCode = '{{ $booking->booking_code }}'; reviewCabinName = '{{ addslashes($booking->cabin->name) }}'"
                                        class="px-4 py-2 rounded-xl bg-forest text-cream text-xs font-semibold hover:bg-forest-light transition cursor-pointer">
                                    &#9733; Tulis Ulasan
                                </button>
                            @elseif($booking->review)
                                <span class="px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-800 text-xs font-semibold">
                                    &#9733; Ulasan terkirim ({{ $booking->review->rating }}/5)
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Modal Ulasan Terverifikasi --}}
    <div x-show="reviewBookingCode" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <div @click.away="reviewBookingCode = null" class="bg-white rounded-3xl max-w-md w-full p-7 shadow-2xl">
            <h3 class="font-display text-2xl font-bold text-forest">Tulis Ulasan Menginap</h3>
            <p class="text-xs text-stone-500 mt-1">Bagikan pengalaman Anda di <strong x-text="reviewCabinName"></strong></p>

            <form :action="'/bookings/' + reviewBookingCode + '/review'" method="POST" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-sage mb-1.5">Rating (1 - 5 Bintang)</label>
                    <select name="rating" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm bg-white outline-none focus:border-forest">
                        <option value="5">★★★★★ (5 - Luar Biasa)</option>
                        <option value="4">★★★★☆ (4 - Sangat Bagus)</option>
                        <option value="3">★★★☆☆ (3 - Cukup Baik)</option>
                        <option value="2">★★☆☆☆ (2 - Kurang)</option>
                        <option value="1">★☆☆☆☆ (1 - Buruk)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-sage mb-1.5">Cerita &amp; Kesan Anda</label>
                    <textarea name="comment" rows="4" required minlength="10"
                              placeholder="Ceritakan kenyamanan kabin, pemandangan, pelayanan..."
                              class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm outline-none focus:border-forest"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="reviewBookingCode = null" class="px-4 py-2.5 rounded-xl border border-stone-300 text-sm font-semibold text-stone-600 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-forest text-cream text-sm font-semibold hover:bg-forest-light cursor-pointer">
                        Kirim Ulasan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
