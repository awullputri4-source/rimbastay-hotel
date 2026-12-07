<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RimbaStay — Boutique Eco-Resort & Glamping Cabin')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream text-stone-800 antialiased min-h-screen flex flex-col">
    {{-- Navbar --}}
    <header x-data="{ mobileOpen: false }" class="no-print sticky top-0 z-50 bg-cream/90 backdrop-blur-md border-b border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                {{-- Brand --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-forest flex items-center justify-center text-cream shadow-sm group-hover:bg-forest-light transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3C7.5 6.5 5 10.5 5 14a7 7 0 0014 0c0-3.5-2.5-7.5-7-11z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21V11m0 4l3-2.5M12 13l-3-2" />
                        </svg>
                    </div>
                    <div>
                        <span class="font-display text-2xl font-bold tracking-tight text-forest block leading-none">RimbaStay</span>
                        <span class="text-[11px] uppercase tracking-[0.2em] text-sage font-medium">Eco-Resort &amp; Glamping</span>
                    </div>
                </a>

                {{-- Desktop Nav --}}
                <nav class="hidden md:flex items-center gap-8 text-sm font-medium">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-forest font-semibold' : 'text-stone-600 hover:text-forest' }} transition">Beranda</a>
                    <a href="{{ route('cabins.index') }}" class="{{ request()->routeIs('cabins.*') ? 'text-forest font-semibold' : 'text-stone-600 hover:text-forest' }} transition">Koleksi Kabin</a>
                    <a href="{{ route('home') }}#experiences" class="text-stone-600 hover:text-forest transition">Add-On Alam</a>
                    <a href="{{ route('home') }}#eco-impact" class="text-stone-600 hover:text-forest transition">Eco-Impact</a>

                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-gold/20 text-bark font-semibold hover:bg-gold/30 transition">
                                <span>Panel Admin</span>
                            </a>
                        @else
                            <a href="{{ route('bookings.index') }}" class="{{ request()->routeIs('bookings.*') ? 'text-forest font-semibold' : 'text-stone-600 hover:text-forest' }} transition">Reservasi Saya</a>
                        @endif
                    @endauth
                </nav>

                {{-- Auth Buttons --}}
                <div class="hidden md:flex items-center gap-3">
                    @auth
                        <div class="flex items-center gap-3 pl-3 border-l border-stone-200">
                            <div class="text-right">
                                <p class="text-sm font-semibold text-forest leading-tight">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-stone-500 capitalize">{{ auth()->user()->role }}</p>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="px-3.5 py-2 text-xs font-semibold rounded-lg border border-stone-300 text-stone-700 hover:bg-stone-100 transition cursor-pointer">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2.5 text-sm font-semibold text-forest hover:text-forest-light transition">Masuk</a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 text-sm font-semibold rounded-xl bg-forest text-cream hover:bg-forest-light shadow-sm transition">
                            Daftar Tamu
                        </a>
                    @endauth
                </div>

                {{-- Mobile Menu Toggle --}}
                <button @click="mobileOpen = !mobileOpen" type="button" class="md:hidden p-2 rounded-lg text-forest hover:bg-cream-dark">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="mobileOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Nav Drawer --}}
        <div x-show="mobileOpen" x-cloak x-transition class="md:hidden border-t border-stone-200 bg-cream px-4 py-4 space-y-2">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-stone-700 hover:bg-cream-dark">Beranda</a>
            <a href="{{ route('cabins.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-stone-700 hover:bg-cream-dark">Koleksi Kabin</a>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-forest bg-gold/20">Panel Admin</a>
                @else
                    <a href="{{ route('bookings.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-stone-700 hover:bg-cream-dark">Reservasi Saya</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-stone-200">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-sm font-semibold text-rose-700 hover:bg-rose-50">Keluar ({{ auth()->user()->name }})</button>
                </form>
            @else
                <div class="pt-2 border-t border-stone-200 flex gap-2">
                    <a href="{{ route('login') }}" class="flex-1 text-center px-4 py-2 rounded-lg border border-forest text-forest text-sm font-semibold">Masuk</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center px-4 py-2 rounded-lg bg-forest text-cream text-sm font-semibold">Daftar</a>
                </div>
            @endauth
        </div>
    </header>

    {{-- Flash Notifications --}}
    @if(session('success') || session('error') || $errors->any())
        <div class="no-print max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-4">
            @if(session('success'))
                <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif
            @if(session('error'))
                <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2 h-2 rounded-full bg-rose-600"></span>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif
            @if($errors->any())
                <div class="px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm">
                    <p class="font-semibold mb-1">Mohon periksa kembali input Anda:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="no-print bg-forest-dark text-stone-300 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 md:grid-cols-4 gap-10">
            <div class="md:col-span-2">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-9 h-9 rounded-lg bg-gold/20 border border-gold/40 flex items-center justify-center text-gold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3C7.5 6.5 5 10.5 5 14a7 7 0 0014 0c0-3.5-2.5-7.5-7-11z" />
                        </svg>
                    </div>
                    <span class="font-display text-2xl font-bold text-cream">RimbaStay</span>
                </div>
                <p class="text-sm text-stone-400 leading-relaxed max-w-md">
                    Boutique Eco-Resort &amp; Glamping Cabin yang memadukan kemewahan ramah lingkungan dengan ketenangan hutan pinus pegunungan. Setiap malam menginap Anda turut menanam satu pohon baru untuk bumi.
                </p>
            </div>
            <div>
                <h4 class="font-sans text-xs font-bold uppercase tracking-widest text-gold mb-4">Jelajahi</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-cream transition">Beranda</a></li>
                    <li><a href="{{ route('cabins.index') }}" class="hover:text-cream transition">Koleksi Kabin</a></li>
                    <li><a href="{{ route('cabins.index', ['category' => 'Forest Cabin']) }}" class="hover:text-cream transition">Forest Cabin</a></li>
                    <li><a href="{{ route('cabins.index', ['category' => 'Lake Dome']) }}" class="hover:text-cream transition">Lake Dome</a></li>
                    <li><a href="{{ route('cabins.index', ['category' => 'Bamboo Villa']) }}" class="hover:text-cream transition">Bamboo Villa</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-sans text-xs font-bold uppercase tracking-widest text-gold mb-4">Lokasi &amp; Kontak</h4>
                <ul class="space-y-2.5 text-sm text-stone-400">
                    <li>Jl. Lembah Pinus No. 88, Kawasan Eco-Wisata Pegunungan</li>
                    <li>Reservasi: +62 812-3456-7890</li>
                    <li>Email: hello@rimbastay.com</li>
                    <li>Check-in: 14:00 WIB &middot; Check-out: 12:00 WIB</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-stone-400">
                <p>&copy; {{ date('Y') }} RimbaStay Boutique Eco-Resort. Tugas Akhir Pemrograman Web 2.</p>
                <p>Dibangun dengan Laravel, Tailwind CSS &amp; Alpine.js</p>
            </div>
        </div>
    </footer>
</body>
</html>
