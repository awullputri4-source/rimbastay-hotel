<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') — RimbaStay</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream text-stone-800 antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="no-print fixed lg:static inset-y-0 left-0 z-40 w-64 bg-forest-dark text-cream flex flex-col transition-transform duration-200">
            <div class="h-20 px-6 flex items-center justify-between border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-lg bg-gold/20 border border-gold/40 flex items-center justify-center text-gold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3C7.5 6.5 5 10.5 5 14a7 7 0 0014 0c0-3.5-2.5-7.5-7-11z" />
                        </svg>
                    </div>
                    <div>
                        <span class="font-display text-xl font-bold block leading-none">RimbaStay</span>
                        <span class="text-[10px] uppercase tracking-[0.2em] text-moss">Admin Resort</span>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-stone-300 hover:text-white">&times;</button>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-1.5 text-sm">
                @php
                    $navItems = [
                        ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Dashboard'],
                        ['route' => 'admin.bookings.index', 'match' => 'admin.bookings.*', 'label' => 'Transaksi Booking'],
                        ['route' => 'admin.cabins.index', 'match' => 'admin.cabins.*', 'label' => 'Manajemen Kabin'],
                        ['route' => 'admin.addons.index', 'match' => 'admin.addons.*', 'label' => 'Add-On Experiences'],
                        ['route' => 'admin.vouchers.index', 'match' => 'admin.vouchers.*', 'label' => 'Kode Voucher'],
                        ['route' => 'admin.reports.index', 'match' => 'admin.reports.*', 'label' => 'Laporan Omzet'],
                    ];
                @endphp

                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center justify-between px-4 py-2.5 rounded-xl font-medium transition {{ request()->routeIs($item['match']) ? 'bg-forest-light text-white shadow-sm' : 'text-stone-300 hover:bg-white/5 hover:text-white' }}">
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="p-4 border-t border-white/10 space-y-2">
                <a href="{{ route('home') }}" class="block w-full text-center px-3 py-2 rounded-lg bg-white/10 hover:bg-white/15 text-xs font-semibold text-cream transition">
                    Lihat Website Publik
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full px-3 py-2 rounded-lg border border-white/15 hover:bg-rose-600/20 text-xs font-semibold text-stone-200 transition cursor-pointer">
                        Keluar ({{ auth()->user()->name }})
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="no-print h-20 bg-white/80 backdrop-blur-md border-b border-stone-200 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-30">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg border border-stone-200 text-forest">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="font-display text-xl sm:text-2xl font-bold text-forest">@yield('page-title', 'Dashboard')</h1>
                        @hasSection('page-subtitle')
                            <p class="text-xs text-stone-500">@yield('page-subtitle')</p>
                        @endif
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    @yield('header-actions')
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-8 max-w-7xl w-full mx-auto">
                @if(session('success'))
                    <div class="no-print mb-6 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="no-print mb-6 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm">
                        {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="no-print mb-6 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
