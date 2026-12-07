@extends('layouts.admin')

@section('title', 'Manajemen Kabin')
@section('page-title', 'Manajemen Unit Kabin')
@section('page-subtitle', 'Kelola daftar kabin, tarif per malam, kapasitas, fasilitas, dan foto unit.')

@section('header-actions')
    <a href="{{ route('admin.cabins.create') }}" class="px-4 py-2.5 rounded-xl bg-forest text-cream text-xs font-bold hover:bg-forest-light shadow-sm transition">
        + Tambah Kabin Baru
    </a>
@endsection

@section('content')
<div class="bg-white rounded-3xl border border-stone-200/80 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-cream text-left text-[11px] uppercase tracking-wider text-sage">
                <tr>
                    <th class="px-5 py-3.5">Unit Kabin</th>
                    <th class="px-5 py-3.5">Kategori</th>
                    <th class="px-5 py-3.5">Tarif / Malam</th>
                    <th class="px-5 py-3.5">Kapasitas</th>
                    <th class="px-5 py-3.5">Booking</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($cabins as $cabin)
                    <tr class="hover:bg-cream/40">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3.5">
                                <img src="{{ $cabin->image_url }}" alt="{{ $cabin->name }}" class="w-16 h-12 rounded-xl object-cover bg-stone-200 shrink-0">
                                <div>
                                    <p class="font-bold text-forest">{{ $cabin->name }}</p>
                                    <p class="text-xs text-stone-500">{{ $cabin->view_type }} &middot; {{ $cabin->size_sqm }} m&sup2;</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-xs font-semibold text-stone-700">{{ $cabin->category }}</td>
                        <td class="px-5 py-4 font-bold text-forest">Rp {{ number_format($cabin->price_per_night, 0, ',', '.') }}</td>
                        <td class="px-5 py-4 text-xs text-stone-600">{{ $cabin->max_guests }} Tamu</td>
                        <td class="px-5 py-4 text-xs text-stone-600">{{ $cabin->bookings_count }} transaksi</td>
                        <td class="px-5 py-4">
                            @if($cabin->is_active)
                                <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">Aktif</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full bg-stone-200 text-stone-700 text-[11px] font-bold">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.cabins.edit', $cabin) }}"
                                   class="px-3 py-1.5 rounded-lg bg-cream-dark text-forest text-xs font-semibold hover:bg-gold/25 transition">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.cabins.destroy', $cabin) }}" onsubmit="return confirm('Hapus kabin {{ addslashes($cabin->name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-200 text-rose-700 text-xs font-semibold hover:bg-rose-50 transition cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-stone-500">Belum ada unit kabin.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
