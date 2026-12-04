<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'PasarTetangga' }} — Direktori UMKM Lokal Berbasis AI</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="flex flex-col min-h-screen text-slate-800 antialiased selection:bg-emerald-500 selection:text-white">

    <!-- Top Notice Bar -->
    <div class="bg-gradient-to-r from-emerald-800 to-emerald-700 text-white text-xs font-medium py-2 px-4 text-center">
        <span>🌱 Dukung Produk Tetangga, Majukan Perekonomian Lokal Indonesia</span>
    </div>

    <!-- Main Navigation Bar -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand / Logo -->
                <div class="flex items-center space-x-3">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                        <div class="w-10 h-10 rounded-xl bg-emerald-600 flex items-center justify-center text-white shadow-md shadow-emerald-500/20 group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <div>
                            <span class="text-xl font-extrabold tracking-tight text-slate-900 flex items-center gap-1">
                                Pasar<span class="text-emerald-600">Tetangga</span>
                            </span>
                            <span class="block text-[10px] -mt-1 font-semibold text-slate-400 uppercase tracking-wider">Direktori UMKM AI</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center space-x-1 lg:space-x-3 font-medium text-sm text-slate-600">
                    <a href="{{ route('home') }}" class="px-3 py-2 rounded-lg hover:text-emerald-600 hover:bg-emerald-50/60 transition {{ request()->routeIs('home') ? 'text-emerald-700 font-semibold bg-emerald-50' : '' }}">
                        Beranda
                    </a>
                    <a href="{{ route('catalog.index') }}" class="px-3 py-2 rounded-lg hover:text-emerald-600 hover:bg-emerald-50/60 transition {{ request()->routeIs('catalog.*') ? 'text-emerald-700 font-semibold bg-emerald-50' : '' }}">
                        Katalog Produk
                    </a>
                    <a href="{{ route('catalog.favorites') }}" class="relative px-3 py-2 rounded-lg hover:text-emerald-600 hover:bg-emerald-50/60 transition flex items-center gap-1.5 {{ request()->routeIs('catalog.favorites') ? 'text-emerald-700 font-semibold bg-emerald-50' : '' }}">
                        <svg class="w-4 h-4 text-rose-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                        </svg>
                        <span>Favorit</span>
                    </a>
                </nav>

                <!-- Auth Buttons / User Menu -->
                <div class="flex items-center space-x-3">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 text-white rounded-lg text-sm font-semibold hover:bg-slate-800 transition shadow-sm">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                                <span>Admin Panel</span>
                            </a>
                        @else
                            <a href="{{ route('seller.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition shadow-sm shadow-emerald-600/20">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <span>Dashboard Toko</span>
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="p-2 text-slate-500 hover:text-rose-600 rounded-lg hover:bg-slate-100 transition" title="Keluar">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-slate-700 hover:text-emerald-600 px-3 py-2">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm shadow-emerald-600/20 transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            <span>Daftar UMKM</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Global Flash Notifications -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if (session()->has('success'))
            <div class="p-4 mb-4 text-sm text-emerald-800 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="p-4 mb-4 text-sm text-rose-800 rounded-xl bg-rose-50 border border-rose-200 flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif
    </div>

    <!-- Main Content Area -->
    <main class="flex-1">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Col 1: About -->
                <div class="md:col-span-2 space-y-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-emerald-600 flex items-center justify-center text-white">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <span class="text-xl font-black text-slate-900">Pasar<span class="text-emerald-600">Tetangga</span></span>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed max-w-md">
                        Sistem Informasi Direktori UMKM Lokal Berbasis AI. Membantu pelaku usaha mikro mempromosikan produk secara digital, menyusun deskripsi produk dengan kecerdasan buatan, dan terhubung langsung ke calon pembeli lokal.
                    </p>
                    <div class="text-xs text-slate-500 font-medium">
                        ✨ Didukung AI Terintegrasi & Kontak Langsung WhatsApp Penjual
                    </div>
                </div>

                <!-- Col 2: Navigasi Cepat -->
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 mb-4">Navigasi</h3>
                    <ul class="space-y-2.5 text-sm text-slate-600">
                        <li><a href="{{ route('home') }}" class="hover:text-emerald-600 transition">Beranda</a></li>
                        <li><a href="{{ route('catalog.index') }}" class="hover:text-emerald-600 transition">Katalog Produk</a></li>
                        <li><a href="{{ route('catalog.favorites') }}" class="hover:text-emerald-600 transition">Produk Favorit</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-emerald-600 transition">Daftarkan Usaha Anda</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-emerald-600 transition">Masuk Akun</a></li>
                    </ul>
                </div>

                <!-- Col 3: Kategori Unggulan -->
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 mb-4">Kategori Populer</h3>
                    <ul class="space-y-2.5 text-sm text-slate-600">
                        <li><a href="{{ route('catalog.index', ['category' => 'Kuliner & Makanan Basah']) }}" class="hover:text-emerald-600 transition">Kuliner & Lauk Pauk</a></li>
                        <li><a href="{{ route('catalog.index', ['category' => 'Camilan & Makanan Ringan']) }}" class="hover:text-emerald-600 transition">Camilan & Keripik</a></li>
                        <li><a href="{{ route('catalog.index', ['category' => 'Minuman & Kopi Lokal']) }}" class="hover:text-emerald-600 transition">Minuman & Jamu</a></li>
                        <li><a href="{{ route('catalog.index', ['category' => 'Kerajinan Tangan & Kriya']) }}" class="hover:text-emerald-600 transition">Kerajinan Tangan</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 mt-8 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
                <p>&copy; {{ date('Y') }} PasarTetangga. Hak Cipta Dilindungi Undang-Undang.</p>
                <p class="flex items-center gap-1">
                    <span>Dibuat dengan</span>
                    <span class="text-rose-500">❤️</span>
                    <span>untuk pemberdayaan UMKM Indonesia</span>
                </p>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>

