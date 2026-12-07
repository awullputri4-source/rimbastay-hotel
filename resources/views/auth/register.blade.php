@extends('layouts.app')

@section('title', 'Daftar Akun Tamu — RimbaStay')

@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="bg-white rounded-3xl shadow-sm border border-stone-200/80 p-8 sm:p-10">
        <div class="text-center mb-8">
            <span class="inline-block px-3 py-1 rounded-full bg-forest/10 text-forest text-xs font-semibold tracking-wide uppercase mb-3">Bergabung Bersama Alam</span>
            <h1 class="font-display text-3xl font-bold text-forest">Buat Akun Tamu</h1>
            <p class="text-sm text-stone-500 mt-2">Nikmati kemudahan booking kabin, E-Voucher instan, dan promo eksklusif.</p>
        </div>

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1.5">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-3 rounded-xl border border-stone-300 focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none text-sm"
                       placeholder="Contoh: Fira Ananda">
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1.5">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-4 py-3 rounded-xl border border-stone-300 focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none text-sm"
                       placeholder="nama@email.com">
            </div>

            <div>
                <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1.5">No. WhatsApp / Telepon</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required
                       class="w-full px-4 py-3 rounded-xl border border-stone-300 focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none text-sm"
                       placeholder="0812-xxxx-xxxx">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1.5">Kata Sandi</label>
                <input type="password" id="password" name="password" required
                       class="w-full px-4 py-3 rounded-xl border border-stone-300 focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none text-sm"
                       placeholder="Minimal 6 karakter">
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1.5">Konfirmasi Kata Sandi</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                       class="w-full px-4 py-3 rounded-xl border border-stone-300 focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none text-sm"
                       placeholder="Ulangi kata sandi">
            </div>

            <button type="submit" class="w-full py-3.5 mt-2 rounded-xl bg-forest text-cream font-semibold hover:bg-forest-light shadow-sm transition cursor-pointer">
                Daftar Sekarang
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-stone-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-forest hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
