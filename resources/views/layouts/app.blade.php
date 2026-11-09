<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NutriScan AI — Smart Nutrition Platform')</title>

    <!-- Google Fonts: Plus Jakarta Sans & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        forest: {
                            800: '#0f4628',
                            850: '#0a341e',
                            900: '#072716',
                            950: '#03170c',
                        },
                        emerald: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#116530',
                            900: '#0d4d25',
                            950: '#052e16',
                        },
                        cream: {
                            50: '#FFFFFF',
                            100: '#FAF8F5',
                            200: '#F5F1E8', // Luxury Organic Warm Canvas
                            300: '#EAE4D5',
                            400: '#DDD5C1',
                        },
                        champagne: {
                            100: '#fcf8ee',
                            200: '#f7edcc',
                            300: '#f0deaa',
                            400: '#e6ca85',
                            500: '#c5a059',
                            600: '#a6823c',
                        },
                        lime: { 400: '#a3e635', 500: '#84cc16' },
                        charcoal: {
                            DEFAULT: '#111813',
                            muted: '#435246',
                            light: '#738376',
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'Outfit', 'sans-serif'],
                        display: ['Outfit', 'Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Chart.js for data visualization -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Canvas Confetti for Achievements -->
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            background-color: #f7f6f1;
            color: #111813;
            font-family: 'Plus Jakarta Sans', 'Outfit', sans-serif;
            background-image: radial-gradient(at 0% 0%, rgba(34, 197, 94, 0.035) 0px, transparent 42%);
            background-attachment: fixed;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #D5CEBE;
            border-radius: 9999px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #B6AD9A;
        }
        /* Aesthetic Luxury Glass Card System */
        .aesthetic-card {
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(221, 213, 193, 0.78);
            box-shadow: 0 8px 28px -18px rgba(17, 24, 19, 0.24);
            transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }
        .aesthetic-card:hover {
            border-color: rgba(34, 197, 94, 0.38);
            box-shadow: 0 16px 34px -18px rgba(7, 39, 22, 0.22);
            transform: translateY(-1px);
        }
        .aesthetic-dark {
            background: linear-gradient(135deg, #072716 0%, #0a341e 50%, #064e3b 100%);
            box-shadow: 0 20px 45px -15px rgba(3, 23, 12, 0.5);
            border: 1px solid rgba(52, 211, 153, 0.2);
        }
        .glass-nav-active {
            background: linear-gradient(135deg, #072716 0%, #0a341e 100%);
            box-shadow: 0 8px 20px -6px rgba(3, 23, 12, 0.4);
        }
        @keyframes laser-scan {
            0% { top: 0%; opacity: 0.85; }
            50% { opacity: 1; }
            100% { top: 96%; opacity: 0.85; }
        }
        .animate-laser {
            animation: laser-scan 2.2s cubic-bezier(0.4, 0, 0.2, 1) infinite alternate;
        }
        @keyframes pulse-subtle {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.04); }
        }
        .animate-pulse-subtle {
            animation: pulse-subtle 3s ease-in-out infinite;
        }
        .font-display {
            font-family: 'Outfit', 'Plus Jakarta Sans', sans-serif;
        }
        .focus-ring:focus-visible,
        button:focus-visible,
        a:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible {
            outline: 3px solid rgba(34, 197, 94, 0.35);
            outline-offset: 3px;
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body class="h-full flex bg-cream-200 text-charcoal antialiased selection:bg-emerald-200 selection:text-emerald-950 font-sans relative">

    <!-- Ambient Glowing Orbs Background -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
        <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-emerald-400/10 blur-[100px]"></div>
        <div class="absolute top-1/2 -right-32 w-[28rem] h-[28rem] rounded-full bg-teal-400/8 blur-[120px]"></div>
        <div class="absolute -bottom-32 left-1/3 w-96 h-96 rounded-full bg-lime-300/8 blur-[100px]"></div>
    </div>

    <!-- Mobile Navigation Drawer Overlay -->
    <div id="mobile-overlay" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden transition-opacity backdrop-blur-sm" onclick="toggleSidebar()"></div>

    <!-- Sidebar Navigation -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-cream-100/95 backdrop-blur-2xl border-r border-cream-400/60 flex flex-col transition-transform duration-300 transform -translate-x-full md:translate-x-0 md:static md:inset-auto shadow-sm">
        
        <!-- Logo Header -->
        <div class="h-20 flex items-center justify-between px-6 border-b border-cream-400/50">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-800 via-forest-900 to-forest-950 text-white flex items-center justify-center shadow-md shadow-forest-950/20 group-hover:scale-105 group-hover:shadow-emerald-900/30 transition-all duration-300 border border-emerald-600/30">
                    <i data-lucide="scan-line" class="w-5 h-5 text-emerald-300"></i>
                </div>
                <div>
                    <span class="text-xl font-black tracking-tight text-forest-950 flex items-center gap-1.5 font-display">
                        Nutri<span class="text-emerald-700">Scan</span>
                        <span class="text-[9px] uppercase px-2 py-0.5 rounded-full bg-emerald-100/90 text-emerald-900 font-extrabold tracking-widest border border-emerald-300/80">AI</span>
                    </span>
                    <p class="text-[10px] font-semibold text-charcoal-light tracking-wider uppercase">Organic Nutrition Vision</p>
                </div>
            </a>
            <button class="md:hidden text-charcoal-muted hover:text-charcoal p-1.5 rounded-xl hover:bg-cream-300 transition" onclick="toggleSidebar()">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Navigation Links -->
        <div class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto custom-scrollbar">
            
            <div class="text-[10px] font-extrabold uppercase tracking-widest text-charcoal-light px-3 mb-2">
                <span>Ruang Anda</span>
            </div>

            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-2xl font-bold text-sm transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-forest-900 to-emerald-900 text-white shadow-lg shadow-forest-950/20 border border-emerald-700/50' : 'text-charcoal-muted hover:bg-cream-300/70 hover:text-forest-950' }}">
                <i data-lucide="layout-grid" class="w-4 h-4 {{ request()->routeIs('dashboard') ? 'text-emerald-300' : 'text-charcoal-light' }}"></i>
                <span>Dashboard Gizi</span>
            </a>

            <!-- Database Makanan (CRUD Master Nutrisi) -->
            <a href="{{ route('foods.index') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-2xl font-bold text-sm transition-all duration-200 {{ request()->routeIs('foods.*') ? 'bg-gradient-to-r from-forest-900 to-emerald-900 text-white shadow-lg shadow-forest-950/20 border border-emerald-700/50' : 'text-charcoal-muted hover:bg-cream-300/70 hover:text-forest-950' }}">
                <i data-lucide="utensils-crossed" class="w-4 h-4 {{ request()->routeIs('foods.*') ? 'text-emerald-300' : 'text-charcoal-light' }}"></i>
                <span>Database Makanan</span>
                <span class="ml-auto text-[10px] px-2 py-0.5 rounded-full {{ request()->routeIs('foods.*') ? 'bg-emerald-800/80 text-emerald-100 border border-emerald-600/40' : 'bg-emerald-100/80 text-emerald-900 border border-emerald-200' }} font-black">TKPI</span>
            </a>

            <!-- AI Food Scanner -->
            <a href="{{ route('scanner.index') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-2xl font-bold text-sm transition-all duration-200 {{ request()->routeIs('scanner.*') ? 'bg-gradient-to-r from-forest-900 to-emerald-900 text-white shadow-lg shadow-forest-950/20 border border-emerald-700/50' : 'text-charcoal-muted hover:bg-cream-300/70 hover:text-forest-950' }}">
                <i data-lucide="scan" class="w-4 h-4 {{ request()->routeIs('scanner.*') ? 'text-emerald-300' : 'text-charcoal-light' }}"></i>
                <span>AI Food Scanner</span>
                <span class="ml-auto text-[10px] px-2 py-0.5 rounded-full bg-gradient-to-r from-champagne-400 to-champagne-500 text-forest-950 font-black shadow-xs">VISION</span>
            </a>

            <!-- Food Diary -->
            <a href="{{ route('diary.index') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-2xl font-bold text-sm transition-all duration-200 {{ request()->routeIs('diary.*') ? 'bg-gradient-to-r from-forest-900 to-emerald-900 text-white shadow-lg shadow-forest-950/20 border border-emerald-700/50' : 'text-charcoal-muted hover:bg-cream-300/70 hover:text-forest-950' }}">
                <i data-lucide="book-marked" class="w-4 h-4 {{ request()->routeIs('diary.*') ? 'text-emerald-300' : 'text-charcoal-light' }}"></i>
                <span>Jurnal Makan Harian</span>
            </a>

            <div class="text-[10px] font-extrabold uppercase tracking-widest text-charcoal-light px-3 mt-7 mb-2">
                <span>Insight</span>
            </div>

            <!-- Nutrition History & Trends -->
            <a href="{{ route('diet.index') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-2xl font-bold text-sm transition-all duration-200 {{ request()->routeIs('diet.*') ? 'bg-gradient-to-r from-forest-900 to-emerald-900 text-white shadow-lg shadow-forest-950/20 border border-emerald-700/50' : 'text-charcoal-muted hover:bg-cream-300/70 hover:text-forest-950' }}">
                <i data-lucide="clipboard-heart" class="w-4 h-4 {{ request()->routeIs('diet.*') ? 'text-emerald-300' : 'text-charcoal-light' }}"></i>
                <span>Program Diet</span>
            </a>

            <a href="{{ route('history.index') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-2xl font-bold text-sm transition-all duration-200 {{ request()->routeIs('history.*') ? 'bg-gradient-to-r from-forest-900 to-emerald-900 text-white shadow-lg shadow-forest-950/20 border border-emerald-700/50' : 'text-charcoal-muted hover:bg-cream-300/70 hover:text-forest-950' }}">
                <i data-lucide="trending-up" class="w-4 h-4 {{ request()->routeIs('history.*') ? 'text-emerald-300' : 'text-charcoal-light' }}"></i>
                <span>Riwayat & Tren Gizi</span>
            </a>

            <!-- AI Assistant -->
            <a href="{{ route('assistant.index') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-2xl font-bold text-sm transition-all duration-200 {{ request()->routeIs('assistant.*') ? 'bg-gradient-to-r from-forest-900 to-emerald-900 text-white shadow-lg shadow-forest-950/20 border border-emerald-700/50' : 'text-charcoal-muted hover:bg-cream-300/70 hover:text-forest-950' }}">
                <i data-lucide="bot" class="w-4 h-4 {{ request()->routeIs('assistant.*') ? 'text-emerald-300' : 'text-charcoal-light' }}"></i>
                <span>Asisten Gizi AI</span>
            </a>

            <!-- Profile & Nutrition Goals -->
            <a href="{{ route('profile.index') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-2xl font-bold text-sm transition-all duration-200 {{ request()->routeIs('profile.*') ? 'bg-gradient-to-r from-forest-900 to-emerald-900 text-white shadow-lg shadow-forest-950/20 border border-emerald-700/50' : 'text-charcoal-muted hover:bg-cream-300/70 hover:text-forest-950' }}">
                <i data-lucide="sliders" class="w-4 h-4 {{ request()->routeIs('profile.*') ? 'text-emerald-300' : 'text-charcoal-light' }}"></i>
                <span>Target & Profil</span>
            </a>
        </div>

        <!-- Sidebar Footer / User Info -->
        <div class="p-4 border-t border-cream-400/60 bg-cream-100/95">
            <div class="flex items-center gap-3 mb-3 p-2.5 rounded-2xl bg-white/70 border border-cream-300/80 shadow-xs">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-forest-900 to-emerald-800 text-white flex items-center justify-center font-black text-sm uppercase shadow-sm border border-emerald-500/30">
                    {{ substr(Auth::user()->name ?? 'U', 0, 2) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-black text-forest-950 truncate">{{ Auth::user()->name }}</p>
                    <p class="text-[11px] text-charcoal-muted truncate font-medium">{{ Auth::user()->email }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 text-xs font-bold text-rose-700 hover:bg-rose-50 rounded-xl transition border border-rose-200/70">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                    <span>Keluar Akun</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Mobile Primary Navigation -->
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-xl border-t border-cream-300/80 px-3 pt-2 pb-[calc(0.5rem+env(safe-area-inset-bottom))] shadow-[0_-8px_24px_-18px_rgba(3,23,12,0.35)]">
        <div class="grid grid-cols-4 gap-1 max-w-md mx-auto">
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-1 py-1.5 rounded-xl text-[10px] font-bold {{ request()->routeIs('dashboard') ? 'text-emerald-800' : 'text-charcoal-light' }}">
                <i data-lucide="home" class="w-5 h-5"></i><span>Beranda</span>
            </a>
            <a href="{{ route('scanner.index') }}" class="flex flex-col items-center gap-1 py-1.5 rounded-xl text-[10px] font-bold {{ request()->routeIs('scanner.*') ? 'text-emerald-800' : 'text-charcoal-light' }}">
                <i data-lucide="scan" class="w-5 h-5"></i><span>Scan</span>
            </a>
            <a href="{{ route('diary.index') }}" class="flex flex-col items-center gap-1 py-1.5 rounded-xl text-[10px] font-bold {{ request()->routeIs('diary.*') ? 'text-emerald-800' : 'text-charcoal-light' }}">
                <i data-lucide="book-open" class="w-5 h-5"></i><span>Jurnal</span>
            </a>
            <a href="{{ route('profile.index') }}" class="flex flex-col items-center gap-1 py-1.5 rounded-xl text-[10px] font-bold {{ request()->routeIs('profile.*') ? 'text-emerald-800' : 'text-charcoal-light' }}">
                <i data-lucide="user-round" class="w-5 h-5"></i><span>Profil</span>
            </a>
        </div>
    </nav>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen overflow-y-auto custom-scrollbar pb-20 md:pb-0">

        <!-- Top Header Bar -->
        <header class="h-20 bg-cream-100/85 backdrop-blur-2xl border-b border-cream-400/50 flex items-center justify-between px-4 sm:px-8 sticky top-0 z-30 transition-all">
            <div class="flex items-center gap-4">
                <button class="md:hidden p-2 rounded-xl text-charcoal-muted hover:bg-cream-300 transition" onclick="toggleSidebar()">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
                <div>
                    <h1 class="text-lg sm:text-xl font-black text-forest-950 tracking-tight font-display">@yield('page_title', 'NutriScan AI Dashboard')</h1>
                    <div class="flex items-center gap-3 text-xs text-charcoal-muted font-medium mt-0.5">
                        <span class="flex items-center gap-1.5">
                            <i data-lucide="calendar" class="w-3.5 h-3.5 text-emerald-700"></i>
                            <span>{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
                        </span>
                        <span class="hidden sm:inline-flex items-center gap-1 font-mono text-[11px] font-bold px-2 py-0.5 rounded-lg bg-cream-200/90 text-forest-950 border border-cream-400/70" id="liveHeaderClock">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span id="liveClockText">--:--:--</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Header Center: Spotlight Search Trigger -->
            <div class="hidden md:flex items-center">
                <button type="button" onclick="openSpotlightModal()"
                    class="group flex items-center gap-3 px-4 py-2 rounded-2xl bg-white/80 border border-cream-400/80 hover:border-emerald-600/50 hover:bg-white text-charcoal-muted hover:text-charcoal transition-all shadow-xs w-64 lg:w-80 backdrop-blur-md">
                    <i data-lucide="search" class="w-4 h-4 text-emerald-700 group-hover:scale-110 transition-transform"></i>
                    <span class="text-xs font-semibold flex-1 text-left">Cari makanan & menu...</span>
                    <kbd class="text-[10px] font-extrabold px-2 py-0.5 rounded-lg bg-cream-200 text-charcoal-muted border border-cream-300 font-mono shadow-xs">Ctrl K</kbd>
                </button>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <button type="button" onclick="openSpotlightModal()" class="hidden sm:inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-white/80 text-charcoal-muted hover:text-forest-950 border border-cream-400/80 shadow-xs transition" title="Cari makanan">
                    <i data-lucide="search" class="w-4 h-4"></i>
                    <span class="hidden lg:inline text-xs font-bold">Cari</span>
                </button>
                <a href="{{ route('scanner.index') }}" class="inline-flex items-center gap-2 text-xs font-extrabold bg-forest-900 text-white px-3.5 sm:px-4 py-2.5 rounded-xl hover:bg-emerald-900 border border-emerald-700/50 transition">
                    <i data-lucide="scan" class="w-4 h-4 text-emerald-300"></i>
                    <span>Scan makanan</span>
                </a>
            </div>
        </header>

        <!-- Spotlight / Command Palette Modal (Ctrl + K) -->
        <div id="spotlightModal" class="hidden fixed inset-0 z-50 flex items-start justify-center pt-16 sm:pt-24 px-4 bg-black/50 backdrop-blur-sm transition-all" onclick="handleSpotlightBackdrop(event)">
            <div class="bg-white rounded-3xl shadow-2xl border border-stone-200 w-full max-w-xl overflow-hidden animate-fade-in" onclick="event.stopPropagation()">
                <!-- Search Box -->
                <div class="p-4 border-b border-stone-200/80 flex items-center gap-3 bg-cream-100/60">
                    <i data-lucide="search" class="w-5 h-5 text-emerald-700 flex-shrink-0"></i>
                    <input type="text" id="spotlightInput" placeholder="Ketik nama makanan, resep, atau menu (misal: 'ayam', 'sate', 'nasi')..."
                        autocomplete="off"
                        class="w-full text-sm font-semibold bg-transparent text-charcoal focus:outline-none placeholder:text-charcoal-light"
                        oninput="handleSpotlightSearch(this.value)">
                    <button onclick="closeSpotlightModal()" class="text-[11px] font-bold px-2 py-1 rounded-lg bg-cream-200 text-charcoal-muted hover:text-charcoal">ESC</button>
                </div>

                <!-- Spotlight Results Area -->
                <div id="spotlightResults" class="p-3 max-h-80 overflow-y-auto custom-scrollbar space-y-1">
                    <!-- Quick Navigation Links (Default State) -->
                    <div id="spotlightDefaultNav" class="space-y-1">
                        <span class="text-[10px] font-extrabold text-charcoal-light uppercase tracking-wider px-3 py-1 block">Akses Cepat</span>
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold text-charcoal hover:bg-emerald-50 hover:text-emerald-900 transition">
                            <i data-lucide="layout-grid" class="w-4 h-4 text-emerald-700"></i>
                            <span>Dashboard Gizi & Kalori</span>
                        </a>
                        <a href="{{ route('scanner.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold text-charcoal hover:bg-emerald-50 hover:text-emerald-900 transition">
                            <i data-lucide="scan" class="w-4 h-4 text-emerald-700"></i>
                            <span>AI Food Scanner (Foto Piring)</span>
                        </a>
                        <a href="{{ route('foods.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold text-charcoal hover:bg-emerald-50 hover:text-emerald-900 transition">
                            <i data-lucide="utensils" class="w-4 h-4 text-emerald-700"></i>
                            <span>Katalog Database Makanan (TKPI Kemenkes)</span>
                        </a>
                        <a href="{{ route('diary.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold text-charcoal hover:bg-emerald-50 hover:text-emerald-900 transition">
                            <i data-lucide="book-marked" class="w-4 h-4 text-emerald-700"></i>
                            <span>Jurnal Makan Harian</span>
                        </a>
                        <a href="{{ route('assistant.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold text-charcoal hover:bg-emerald-50 hover:text-emerald-900 transition">
                            <i data-lucide="bot" class="w-4 h-4 text-emerald-700"></i>
                            <span>Tanya Asisten Gizi AI</span>
                        </a>
                    </div>
                    <div id="spotlightDynamicList" class="hidden space-y-1"></div>
                    <div id="spotlightEmptyList" class="hidden p-6 text-center text-xs text-charcoal-muted">
                        <i data-lucide="search-x" class="w-8 h-8 text-stone-300 mx-auto mb-2"></i>
                        <span>Makanan tidak ditemukan. Coba kata kunci lain atau tambahkan baru.</span>
                    </div>
                </div>

                <!-- Footer Hint -->
                <div class="px-4 py-2.5 bg-cream-100 border-t border-stone-200 text-[11px] text-charcoal-light flex items-center justify-between">
                    <span>Gunakan <kbd class="px-1.5 py-0.5 rounded bg-cream-200 border text-[10px]">↑</kbd> <kbd class="px-1.5 py-0.5 rounded bg-cream-200 border text-[10px]">↓</kbd> untuk memilih</span>
                    <span class="font-bold text-emerald-800">NutriScan Instant Vision</span>
                </div>
            </div>
        </div>

        <!-- Global Toast Notification Container -->
        <div id="toastContainer" class="fixed bottom-6 right-6 z-50 flex flex-col gap-2.5 pointer-events-none max-w-sm w-full px-4 sm:px-0"></div>

        <!-- Flash Notifications -->
        <div class="px-4 sm:px-8 mt-5">
            @if(session('success'))
                <div class="flex items-center gap-3 p-4 rounded-2xl bg-emerald-50/90 border border-emerald-200/80 text-emerald-950 shadow-sm backdrop-blur-md">
                    <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-700"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-bold">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="flex items-center gap-3 p-4 rounded-2xl bg-rose-50/90 border border-rose-200/80 text-rose-950 shadow-sm backdrop-blur-md">
                    <div class="w-8 h-8 rounded-xl bg-rose-100 flex items-center justify-center flex-shrink-0">
                        <i data-lucide="alert-circle" class="w-5 h-5 text-rose-700"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-bold">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if(session('info'))
                <div class="flex items-center gap-3 p-4 rounded-2xl bg-amber-50/90 border border-amber-200/80 text-amber-950 shadow-sm backdrop-blur-md">
                    <div class="w-8 h-8 rounded-xl bg-amber-100 flex items-center justify-center flex-shrink-0">
                        <i data-lucide="info" class="w-5 h-5 text-amber-700"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-bold">{{ session('info') }}</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Main Workspace -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1680px] w-full mx-auto">
            @yield('content')
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobile-overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        /* ══════════════ Web Audio Sound Synthesizer ══════════════ */
        let soundEnabled = localStorage.getItem('nutriscan_sound') !== 'disabled';

        function updateSoundButtonUI() {
            const icon = document.getElementById('soundIcon');
            if (icon) {
                if (soundEnabled) {
                    icon.setAttribute('data-lucide', 'volume-2');
                    icon.classList.remove('text-charcoal-muted');
                    icon.classList.add('text-emerald-700');
                } else {
                    icon.setAttribute('data-lucide', 'volume-x');
                    icon.classList.remove('text-emerald-700');
                    icon.classList.add('text-charcoal-muted');
                }
                lucide.createIcons();
            }
        }

        function toggleSoundEffects() {
            soundEnabled = !soundEnabled;
            localStorage.setItem('nutriscan_sound', soundEnabled ? 'enabled' : 'disabled');
            updateSoundButtonUI();
            if (soundEnabled) {
                playNutriSound('pop');
                showNutriToast('Efek Suara Aktif', 'Audio antarmuka telah diaktifkan.', 'info');
            } else {
                showNutriToast('Efek Suara Dibisukan', 'Audio antarmuka telah dinonaktifkan.', 'info');
            }
        }

        function playNutriSound(type = 'click') {
            if (!soundEnabled) return;
            try {
                const AudioContext = window.AudioContext || window.webkitAudioContext;
                if (!AudioContext) return;
                const ctx = new AudioContext();

                if (type === 'click' || type === 'pop') {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(600, ctx.currentTime);
                    osc.frequency.exponentialRampToValueAtTime(300, ctx.currentTime + 0.08);
                    gain.gain.setValueAtTime(0.12, ctx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.08);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start();
                    osc.stop(ctx.currentTime + 0.08);
                } else if (type === 'water') {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'triangle';
                    osc.frequency.setValueAtTime(400, ctx.currentTime);
                    osc.frequency.exponentialRampToValueAtTime(800, ctx.currentTime + 0.12);
                    gain.gain.setValueAtTime(0.15, ctx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.12);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start();
                    osc.stop(ctx.currentTime + 0.12);
                } else if (type === 'success' || type === 'celebrate') {
                    const now = ctx.currentTime;
                    [523.25, 659.25, 783.99, 1046.50].forEach((freq, i) => {
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.type = 'sine';
                        osc.frequency.value = freq;
                        gain.gain.setValueAtTime(0.08, now + (i * 0.07));
                        gain.gain.exponentialRampToValueAtTime(0.001, now + (i * 0.07) + 0.25);
                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        osc.start(now + (i * 0.07));
                        osc.stop(now + (i * 0.07) + 0.25);
                    });
                }
            } catch (e) {
                // Ignore audio permission errors
            }
        }

        /* ══════════════ Modern Toast Notifications ══════════════ */
        function showNutriToast(title, message, type = 'success') {
            const container = document.getElementById('toastContainer');
            if (!container) return;

            const toast = document.createElement('div');
            toast.className = 'pointer-events-auto flex items-start gap-3 p-4 rounded-2xl bg-white/95 backdrop-blur-md border shadow-xl shadow-stone-900/10 transition-all duration-300 transform translate-y-3 opacity-0';

            let iconColor = 'text-emerald-700 bg-emerald-100';
            let iconName = 'check-circle-2';
            let borderColor = 'border-emerald-200';

            if (type === 'error') {
                iconColor = 'text-rose-700 bg-rose-100';
                iconName = 'alert-circle';
                borderColor = 'border-rose-200';
            } else if (type === 'info') {
                iconColor = 'text-teal-700 bg-teal-100';
                iconName = 'info';
                borderColor = 'border-teal-200';
            }

            toast.classList.add(borderColor);
            toast.innerHTML = `
                <div class="w-8 h-8 rounded-xl ${iconColor} flex items-center justify-center flex-shrink-0">
                    <i data-lucide="${iconName}" class="w-4 h-4"></i>
                </div>
                <div class="flex-1 min-w-0 pr-2">
                    <h5 class="text-xs font-black text-charcoal truncate">${title}</h5>
                    <p class="text-[11px] text-charcoal-muted leading-tight mt-0.5">${message}</p>
                </div>
                <button type="button" class="text-charcoal-light hover:text-charcoal p-1" onclick="this.parentElement.remove()">
                    <i data-lucide="x" class="w-3.5 h-3.5"></i>
                </button>
            `;

            container.appendChild(toast);
            lucide.createIcons();

            requestAnimationFrame(() => {
                toast.classList.remove('translate-y-3', 'opacity-0');
            });

            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-2');
                setTimeout(() => toast.remove(), 300);
            }, 4000);
        }

        /* ══════════════ Spotlight Quick Search (Ctrl + K) ══════════════ */
        let spotlightTimeout = null;

        function openSpotlightModal() {
            const modal = document.getElementById('spotlightModal');
            modal.classList.remove('hidden');
            const input = document.getElementById('spotlightInput');
            input.value = '';
            input.focus();
            document.getElementById('spotlightDefaultNav').classList.remove('hidden');
            document.getElementById('spotlightDynamicList').classList.add('hidden');
            document.getElementById('spotlightEmptyList').classList.add('hidden');
            playNutriSound('pop');
        }

        function closeSpotlightModal() {
            const modal = document.getElementById('spotlightModal');
            modal.classList.add('hidden');
        }

        function handleSpotlightBackdrop(e) {
            if (e.target.id === 'spotlightModal') {
                closeSpotlightModal();
            }
        }

        async function handleSpotlightSearch(query) {
            const term = query.trim();
            const defaultNav = document.getElementById('spotlightDefaultNav');
            const dynamicList = document.getElementById('spotlightDynamicList');
            const emptyList = document.getElementById('spotlightEmptyList');

            if (!term) {
                defaultNav.classList.remove('hidden');
                dynamicList.classList.add('hidden');
                emptyList.classList.add('hidden');
                return;
            }

            defaultNav.classList.add('hidden');
            clearTimeout(spotlightTimeout);

            spotlightTimeout = setTimeout(async () => {
                try {
                    const res = await fetch(`/foods-search-json?q=${encodeURIComponent(term)}`);
                    const foods = await res.json();

                    if (!foods || foods.length === 0) {
                        dynamicList.classList.add('hidden');
                        emptyList.classList.remove('hidden');
                    } else {
                        emptyList.classList.add('hidden');
                        dynamicList.classList.remove('hidden');
                        dynamicList.innerHTML = foods.map(f => `
                            <a href="/foods/${f.id}" class="flex items-center justify-between p-2.5 rounded-xl hover:bg-emerald-50 transition border border-transparent hover:border-emerald-200 group">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-xl bg-cream-200 border border-stone-200 flex items-center justify-center font-bold text-xs text-emerald-800 flex-shrink-0 overflow-hidden">
                                        ${f.image_url ? `<img src="${f.image_url}" class="w-full h-full object-cover">` : f.name.charAt(0)}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-black text-charcoal group-hover:text-emerald-900 truncate">${f.name}</p>
                                        <p class="text-[10px] text-charcoal-muted">${f.category} &bull; ${f.protein_per_100g}g Protein</p>
                                    </div>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <span class="text-xs font-black text-emerald-800">${f.calories_per_100g} kkal</span>
                                    <span class="block text-[9px] text-charcoal-light">/100g</span>
                                </div>
                            </a>
                        `).join('');
                    }
                } catch (e) {
                    console.error(e);
                }
            }, 200);
        }

        /* ══════════════ Real-Time Header Digital Clock ══════════════ */
        function updateHeaderClock() {
            const clockEl = document.getElementById('liveClockText');
            if (!clockEl) return;
            const now = new Date();
            const h = String(now.getHours()).padStart(2, '0');
            const m = String(now.getMinutes()).padStart(2, '0');
            const s = String(now.getSeconds()).padStart(2, '0');
            clockEl.textContent = `${h}:${m}:${s} WIB`;
        }

        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                openSpotlightModal();
            } else if (e.key === 'Escape') {
                closeSpotlightModal();
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
            updateSoundButtonUI();
            updateHeaderClock();
            setInterval(updateHeaderClock, 1000);
        });
    </script>
</body>
</html>
