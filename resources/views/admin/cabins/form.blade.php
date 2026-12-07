@extends('layouts.admin')

@php $isEdit = $cabin->exists; @endphp

@section('title', $isEdit ? 'Edit Kabin' : 'Tambah Kabin')
@section('page-title', $isEdit ? 'Edit Unit: '.$cabin->name : 'Tambah Unit Kabin Baru')

@section('header-actions')
    <a href="{{ route('admin.cabins.index') }}" class="px-4 py-2 rounded-xl border border-stone-300 text-stone-700 text-xs font-semibold hover:bg-stone-50">
        &larr; Kembali
    </a>
@endsection

@section('content')
<div class="max-w-3xl bg-white rounded-3xl border border-stone-200/80 shadow-sm p-7 sm:p-8">
    <form method="POST"
          action="{{ $isEdit ? route('admin.cabins.update', $cabin) : route('admin.cabins.store') }}"
          enctype="multipart/form-data"
          class="space-y-5">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-sage mb-1.5">Nama Kabin</label>
                <input type="text" name="name" value="{{ old('name', $cabin->name) }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-forest outline-none"
                       placeholder="Contoh: Pinus Canopy Cabin">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-sage mb-1.5">Kategori</label>
                <select name="category" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white focus:border-forest outline-none">
                    @foreach(['Forest Cabin', 'Lake Dome', 'Treehouse Suite', 'Bamboo Villa'] as $cat)
                        <option value="{{ $cat }}" @selected(old('category', $cabin->category) === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-sage mb-1.5">Tarif / Malam (Rp)</label>
                <input type="number" name="price_per_night" value="{{ old('price_per_night', $cabin->price_per_night ?? 950000) }}" min="100000" step="10000" required
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-forest outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-sage mb-1.5">Maks. Tamu</label>
                <input type="number" name="max_guests" value="{{ old('max_guests', $cabin->max_guests ?? 2) }}" min="1" max="12" required
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-forest outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-sage mb-1.5">Luas (m&sup2;)</label>
                <input type="number" name="size_sqm" value="{{ old('size_sqm', $cabin->size_sqm ?? 40) }}" min="12" max="500" required
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-forest outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-sage mb-1.5">Pemandangan (View Type)</label>
            <input type="text" name="view_type" value="{{ old('view_type', $cabin->view_type) }}" required
                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-forest outline-none"
                   placeholder="Contoh: Hutan Pinus Berkabut / Danau Pegunungan">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-sage mb-1.5">Deskripsi Lengkap</label>
            <textarea name="description" rows="4" required
                      class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-forest outline-none">{{ old('description', $cabin->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-sage mb-1.5">Fasilitas (Pisahkan dengan koma)</label>
            <input type="text" name="facilities_text"
                   value="{{ old('facilities_text', implode(', ', $cabin->facilities ?? ['King Bed Organik', 'Wi-Fi Starlink', 'Air Hangat Solar', 'Teras Pribadi'])) }}"
                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-forest outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-sage mb-1.5">Foto Kabin (JPG/PNG/WEBP, maks. 4MB)</label>
            @if($isEdit && $cabin->image_path)
                <img src="{{ $cabin->image_url }}" alt="{{ $cabin->name }}" class="w-44 h-28 object-cover rounded-xl mb-3 border border-stone-200">
            @endif
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
                   class="block w-full text-sm text-stone-700 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-forest file:text-cream border border-stone-300 rounded-xl p-2">
        </div>

        <label class="inline-flex items-center gap-2.5 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $cabin->exists ? $cabin->is_active : true))
                   class="rounded border-stone-300 text-forest focus:ring-forest">
            <span class="text-sm font-medium text-stone-700">Unit aktif dan tampil di halaman publik</span>
        </label>

        <div class="pt-4 border-t border-stone-100 flex justify-end gap-3">
            <a href="{{ route('admin.cabins.index') }}" class="px-5 py-2.5 rounded-xl border border-stone-300 text-sm font-semibold text-stone-600">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-forest text-cream text-sm font-bold hover:bg-forest-light shadow-sm transition cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Tambahkan Kabin' }}
            </button>
        </div>
    </form>
</div>
@endsection
