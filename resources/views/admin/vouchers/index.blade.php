@extends('layouts.admin')

@section('title', 'Manajemen Kode Voucher')
@section('page-title', 'Kode Promo & Voucher')
@section('page-subtitle', 'Buat dan pantau kuota pemakaian kode promo diskon RimbaStay.')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
    {{-- Create Voucher Form --}}
    <div class="lg:col-span-4 bg-white rounded-3xl border border-stone-200/80 shadow-sm p-6">
        <h2 class="font-display text-lg font-bold text-forest mb-4">Buat Voucher Promo</h2>
        <form method="POST" action="{{ route('admin.vouchers.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-sage mb-1">Kode Voucher</label>
                <input type="text" name="code" value="{{ old('code') }}" required placeholder="Contoh: LIBURAN20"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm font-mono uppercase outline-none focus:border-forest">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-sage mb-1">Keterangan</label>
                <input type="text" name="description" value="{{ old('description') }}" placeholder="Promo akhir tahun RimbaStay"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm outline-none focus:border-forest">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-sage mb-1">Jenis Diskon</label>
                    <select name="discount_type" class="w-full px-3 py-2.5 rounded-xl border border-stone-300 text-sm bg-white outline-none focus:border-forest">
                        <option value="percent">Persentase (%)</option>
                        <option value="fixed">Nominal (Rp)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-sage mb-1">Nilai Diskon</label>
                    <input type="number" name="discount_value" value="{{ old('discount_value', 15) }}" min="1" required
                           class="w-full px-3 py-2.5 rounded-xl border border-stone-300 text-sm outline-none focus:border-forest">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-sage mb-1">Batas Kuota</label>
                    <input type="number" name="max_uses" value="{{ old('max_uses', 50) }}" min="1"
                           class="w-full px-3 py-2.5 rounded-xl border border-stone-300 text-sm outline-none focus:border-forest">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-sage mb-1">Berlaku Hingga</label>
                    <input type="date" name="valid_until" value="{{ old('valid_until', now()->addMonths(3)->toDateString()) }}"
                           class="w-full px-3 py-2.5 rounded-xl border border-stone-300 text-sm outline-none focus:border-forest">
                </div>
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-forest text-cream text-sm font-bold hover:bg-forest-light transition cursor-pointer">
                + Tambah Voucher
            </button>
        </form>
    </div>

    {{-- Vouchers Table --}}
    <div class="lg:col-span-8 bg-white rounded-3xl border border-stone-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-cream text-left text-[11px] uppercase tracking-wider text-sage">
                    <tr>
                        <th class="px-5 py-3.5">Kode</th>
                        <th class="px-5 py-3.5">Nilai Potongan</th>
                        <th class="px-5 py-3.5">Pemakaian</th>
                        <th class="px-5 py-3.5">Berlaku Sampai</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach($vouchers as $voucher)
                        <tr class="hover:bg-cream/40">
                            <td class="px-5 py-4">
                                <span class="font-mono font-bold text-forest bg-gold/20 px-2.5 py-1 rounded-lg">{{ $voucher->code }}</span>
                                <p class="text-xs text-stone-500 mt-1">{{ $voucher->description }}</p>
                            </td>
                            <td class="px-5 py-4 font-bold text-forest">{{ $voucher->formatted_value }}</td>
                            <td class="px-5 py-4 text-xs text-stone-600">{{ $voucher->used_count }} / {{ $voucher->max_uses ?? '∞' }}</td>
                            <td class="px-5 py-4 text-xs text-stone-600">{{ $voucher->valid_until?->translatedFormat('d M Y') ?? 'Tanpa batas' }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $voucher->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-600' }}">
                                    {{ $voucher->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex gap-2">
                                    <form method="POST" action="{{ route('admin.vouchers.toggle', $voucher) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-cream-dark text-forest text-xs font-semibold hover:bg-gold/25 cursor-pointer">
                                            {{ $voucher->is_active ? 'Off' : 'On' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.vouchers.destroy', $voucher) }}" onsubmit="return confirm('Hapus voucher {{ $voucher->code }}?')">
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
