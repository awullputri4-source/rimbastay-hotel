@extends('layouts.app')

@section('title', 'Masuk — RimbaStay Eco-Resort')

@section('content')
<div class="max-w-md mx-auto px-4 py-16" x-data="{ email: '{{ old('email') }}', password: '' }">
    <div class="bg-white rounded-3xl shadow-sm border border-stone-200/80 p-8 sm:p-10">
        <div class="text-center mb-8">
            <span class="inline-block px-3 py-1 rounded-full bg-forest/10 text-forest text-xs font-semibold tracking-wide uppercase mb-3">Selamat Datang Kembali</span>
            <h1 class="font-display text-3xl font-bold text-forest">Masuk ke RimbaStay</h1>
            <p class="text-sm text-stone-500 mt-2">Kelola reservasi kabin atau lanjutkan perjalanan alam Anda.</p>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1.5">Email</label>
                <input type="email" id="email" name="email" x-model="email" required autofocus
                       class="w-full px-4 py-3 rounded-xl border border-stone-300 focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none text-sm"
                       placeholder="nama@email.com">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1.5">Kata Sandi</label>
                <input type="password" id="password" name="password" x-model="password" required
                       class="w-full px-4 py-3 rounded-xl border border-stone-300 focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none text-sm"
                       placeholder="••••••••">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-stone-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-stone-300 text-forest focus:ring-forest">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-forest text-cream font-semibold hover:bg-forest-light shadow-sm transition cursor-pointer">
                Masuk Sekarang
            </button>
        </form>

        {{-- Demo Accounts Quick-Fill for Easy Testing / Presentation --}}
        <div class="mt-7 pt-6 border-t border-stone-200">
            <p class="text-xs font-semibold uppercase tracking-wider text-stone-400 text-center mb-3">Akun Demo Cepat (Presentasi)</p>
            <div class="grid grid-cols-2 gap-2.5">
                <button type="button" @click="email = 'budi@example.com'; password = 'password'"
                        class="px-3 py-2 rounded-xl border border-stone-200 bg-cream hover:bg-cream-dark text-xs font-semibold text-forest transition cursor-pointer">
                    Isi Akun Tamu
                </button>
                <button type="button" @click="email = 'admin@rimbastay.com'; password = 'password'"
                        class="px-3 py-2 rounded-xl border border-gold/40 bg-gold/10 hover:bg-gold/20 text-xs font-semibold text-bark transition cursor-pointer">
                    Isi Akun Admin
                </button>
            </div>
        </div>

        <p class="mt-6 text-center text-sm text-stone-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-forest hover:underline">Daftar sebagai Tamu</a>
        </p>
    </div>
</div>
@endsection
