@extends('layouts.admin')

@section('title', 'Manajemen Add-On Experiences')
@section('page-title', 'Add-On Experiences')
@section('page-subtitle', 'Kelola layanan tambahan yang dapat dipilih tamu saat reservasi kabin.')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
    {{-- Create Addon Form --}}
    <div class="lg:col-span-4 bg-white rounded-3xl border border-stone-200/80 shadow-sm p-6">
        <h2 class="font-display text-lg font-bold text-forest mb-4">Tambah Add-On Baru</h2>
        <form method="POST" action="{{ route('admin.addons.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-sage mb-1">Nama Layanan</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm outline-none focus:border-forest"
                       placeholder="Contoh: Sunset Kayak Tour">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-sage mb-1">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', 150000) }}" min="10000" step="5000" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm outline-none focus:border-forest">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-sage mb-1">Skema Harga</label>
                <select name="pricing_type" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm bg-white outline-none focus:border-forest">
                    <option value="per_stay">Per Menginap (Sekali Bayar)</option>
                    <option value="per_night">Per Malam (Dikalikan Jumlah Malam)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-sage mb-1">Deskripsi Singkat</label>
                <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm outline-none focus:border-forest">{{ old('description') }}</textarea>
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-forest text-cream text-sm font-bold hover:bg-forest-light transition cursor-pointer">
                + Simpan Add-On
            </button>
        </form>
    </div>

    {{-- Addons List --}}
    <div class="lg:col-span-8 bg-white rounded-3xl border border-stone-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-cream text-left text-[11px] uppercase tracking-wider text-sage">
                    <tr>
                        <th class="px-5 py-3.5">Nama &amp; Deskripsi</th>
                        <th class="px-5 py-3.5">Harga</th>
                        <th class="px-5 py-3.5">Dipilih</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach($addons as $addon)
                        <tr class="hover:bg-cream/40">
                            <td class="px-5 py-4">
                                <p class="font-bold text-forest">{{ $addon->name }}</p>
                                <p class="text-xs text-stone-500 mt-0.5 max-w-xs">{{ $addon->description }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-bold text-forest">Rp {{ number_format($addon->price, 0, ',', '.') }}</p>
                                <p class="text-[11px] text-stone-500">{{ $addon->pricing_label }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs text-stone-600">{{ $addon->booking_addons_count }}x</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $addon->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-600' }}">
                                    {{ $addon->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <form method="POST" action="{{ route('admin.addons.update', $addon) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="name" value="{{ $addon->name }}">
                                        <input type="hidden" name="description" value="{{ $addon->description }}">
                                        <input type="hidden" name="price" value="{{ $addon->price }}">
                                        <input type="hidden" name="pricing_type" value="{{ $addon->pricing_type }}">
                                        <input type="hidden" name="is_active" value="{{ $addon->is_active ? 0 : 1 }}">
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-cream-dark text-forest text-xs font-semibold hover:bg-gold/25 cursor-pointer">
                                            {{ $addon->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.addons.destroy', $addon) }}" onsubmit="return confirm('Hapus add-on ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-200 text-rose-700 text-xs font-semibold hover:bg-rose-50 cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
