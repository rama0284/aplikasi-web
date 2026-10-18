<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NutriScan AI — Smart Food & Nutrition Vision')</title>

    <!-- Google Fonts -->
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
                            850: '#0a341e',
                            900: '#072716',
                            950: '#03170c',
                        },
                        emerald: {
                            50: '#f0fdf4', 100: '#dcfce7', 200: '#bbf7d0', 300: '#86efac',
                            400: '#4ade80', 500: '#22c55e', 600: '#16a34a', 700: '#15803d',
                            800: '#116530', 900: '#0d4d25', 950: '#052e16',
                        },
                        cream: {
                            50: '#FFFFFF', 100: '#FAF8F5', 200: '#F5F1E8', 300: '#EAE4D5', 400: '#DDD5C1',
                        },
                        champagne: {
                            100: '#fcf8ee',
                            200: '#f7edcc',
                            400: '#e6ca85',
                            500: '#c5a059',
                            600: '#a6823c',
                        },
                        charcoal: {
                            DEFAULT: '#111813', muted: '#435246', light: '#738376',
                        },
                        lime: { 400: '#a3e635', 500: '#84cc16' }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'Outfit', 'sans-serif'],
                        display: ['Outfit', 'Plus Jakarta Sans', 'sans-serif'],
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-10px)' },
                        },
                        'fade-up': {
                            '0%': { opacity: '0', transform: 'translateY(16px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                    },
                    animation: {
                        float: 'float 6s ease-in-out infinite',
                        'fade-up': 'fade-up 0.7s cubic-bezier(0.16, 1, 0.3, 1) both',
                    }
                }
            }
        }
    </script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            background-color: #F5F1E8;
            color: #111813;
            font-family: 'Plus Jakarta Sans', 'Outfit', sans-serif;
            background-image: 
                radial-gradient(at 0% 0%, rgba(34, 197, 94, 0.06) 0px, transparent 45%),
                radial-gradient(at 100% 10%, rgba(197, 160, 89, 0.05) 0px, transparent 40%),
                radial-gradient(at 50% 90%, rgba(16, 185, 129, 0.04) 0px, transparent 50%);
            background-attachment: fixed;
        }
        .text-balance { text-wrap: balance; }
        .glass-nav {
            background: rgba(245, 241, 232, 0.82);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid rgba(221, 213, 193, 0.65);
        }
        .luxury-card {
            background: rgba(255, 255, 255, 0.90);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(221, 213, 193, 0.75);
            box-shadow: 0 4px 24px -2px rgba(17, 24, 19, 0.03), 0 1px 2px rgba(17, 24, 19, 0.02);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .luxury-card:hover {
            border-color: rgba(34, 197, 94, 0.45);
            box-shadow: 0 18px 40px -10px rgba(7, 39, 22, 0.10);
            transform: translateY(-2px);
        }
        .luxury-pill {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(221, 213, 193, 0.8);
        }
    </style>
</head>
<body class="min-h-full flex flex-col bg-cream-200 text-charcoal antialiased selection:bg-emerald-200 selection:text-emerald-950 font-sans">

    <!-- Navigation Header -->
    <nav class="sticky top-0 z-50 glass-nav border-b border-cream-400/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Brand Logo -->
                <a href="{{ route('landing') }}" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-800 via-forest-900 to-forest-950 text-white flex items-center justify-center shadow-lg shadow-forest-950/20 group-hover:scale-105 group-hover:shadow-emerald-900/30 transition-all duration-300 border border-emerald-600/30">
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

                <!-- Nav Links (Pill Style) -->
                <div class="hidden md:flex items-center gap-1.5 luxury-pill rounded-full px-2 py-1.5 shadow-xs">
                    <a href="{{ route('landing') }}#fitur" class="px-4 py-1.5 text-xs font-bold text-charcoal-muted hover:text-forest-950 hover:bg-white rounded-full transition-all duration-200">Fitur Cerdas</a>
                    <a href="{{ route('landing') }}#cara-kerja" class="px-4 py-1.5 text-xs font-bold text-charcoal-muted hover:text-forest-950 hover:bg-white rounded-full transition-all duration-200">Cara Kerja</a>
                    <a href="{{ route('landing') }}#galeri" class="px-4 py-1.5 text-xs font-bold text-charcoal-muted hover:text-forest-950 hover:bg-white rounded-full transition-all duration-200">Katalog Gizi</a>
                    <a href="{{ route('landing') }}#teknologi" class="px-4 py-1.5 text-xs font-bold text-charcoal-muted hover:text-forest-950 hover:bg-white rounded-full transition-all duration-200">Teknologi Vision</a>
                </div>

                <!-- Auth Buttons -->
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-xs font-extrabold bg-gradient-to-r from-forest-900 to-emerald-900 text-white px-5 py-2.5 rounded-2xl hover:shadow-lg hover:shadow-forest-950/25 hover:scale-[1.02] border border-emerald-700/50 transition-all duration-200">
                            <i data-lucide="layout-dashboard" class="w-4 h-4 text-emerald-300"></i>
                            <span>Buka Dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline text-xs font-bold text-charcoal-muted hover:text-forest-950 px-4 py-2 transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 text-xs font-extrabold bg-gradient-to-r from-forest-900 via-emerald-900 to-forest-850 text-white px-5 py-2.5 rounded-2xl hover:shadow-lg hover:shadow-forest-950/25 hover:scale-[1.02] border border-emerald-700/40 transition-all duration-200">
                            <span>Mulai Gratis</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-emerald-300"></i>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Notifications -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if(session('success'))
            <div class="flex items-center gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 shadow-sm">
                <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 flex-shrink-0"></i>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
        @endif
        @if(session('error'))
            <div class="flex items-center gap-3 p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 shadow-sm">
                <i data-lucide="alert-circle" class="w-5 h-5 text-red-600 flex-shrink-0"></i>
                <p class="text-sm font-medium">{{ session('error') }}</p>
            </div>
        @endif
        @if(session('info'))
            <div class="flex items-center gap-3 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 shadow-sm">
                <i data-lucide="info" class="w-5 h-5 text-amber-600 flex-shrink-0"></i>
                <p class="text-sm font-medium">{{ session('info') }}</p>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-b from-forest-900 to-forest-950 text-emerald-100/80 pt-16 pb-10 mt-20 border-t border-forest-850/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-12 border-b border-emerald-900/40">
                <div class="md:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-emerald-600 to-emerald-900 text-white flex items-center justify-center border border-emerald-400/30 shadow-md shadow-forest-950/40">
                            <i data-lucide="scan-line" class="w-5 h-5 text-emerald-300"></i>
                        </div>
                        <div>
                            <span class="text-xl font-black text-white tracking-tight font-display">NutriScan <span class="text-emerald-400">AI</span></span>
                            <p class="text-[10px] text-emerald-400/80 uppercase font-semibold tracking-wider">Next-Gen Nutrition Intelligence</p>
                        </div>
                    </div>
                    <p class="text-xs sm:text-sm leading-relaxed max-w-md text-emerald-200/70 font-normal">
                        Platform kecerdasan buatan terdepan untuk mengenali piring makanan nusantara dan internasional dari foto, menghitung nutrisi presisi berdasarkan database TKPI Kemenkes, dan mendampingi hidup sehat Anda.
                    </p>
                    <div class="flex items-center gap-2 pt-2">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-900/60 text-emerald-300 border border-emerald-700/40">Kemenkes TKPI Standard</span>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-900/40 text-champagne-400 border border-champagne-500/30">9Router AI Vision</span>
                    </div>
                </div>
                <div>
                    <h4 class="text-white font-extrabold text-xs uppercase tracking-wider mb-4 font-display">Eksplorasi</h4>
                    <ul class="space-y-2.5 text-xs text-emerald-200/70">
                        <li><a href="{{ route('landing') }}#fitur" class="hover:text-emerald-300 transition-colors flex items-center gap-2"><i data-lucide="chevron-right" class="w-3 h-3 text-emerald-500"></i> Fitur Analisis</a></li>
                        <li><a href="{{ route('landing') }}#cara-kerja" class="hover:text-emerald-300 transition-colors flex items-center gap-2"><i data-lucide="chevron-right" class="w-3 h-3 text-emerald-500"></i> Cara Kerja AI</a></li>
                        <li><a href="{{ route('landing') }}#galeri" class="hover:text-emerald-300 transition-colors flex items-center gap-2"><i data-lucide="chevron-right" class="w-3 h-3 text-emerald-500"></i> Katalog Makanan</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-emerald-300 transition-colors flex items-center gap-2"><i data-lucide="chevron-right" class="w-3 h-3 text-emerald-500"></i> Daftar Akun Baru</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-extrabold text-xs uppercase tracking-wider mb-4 font-display">Teknologi Modern</h4>
                    <ul class="space-y-2.5 text-xs text-emerald-200/70">
                        <li class="flex items-center gap-2"><i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-400"></i> Laravel 12 Architecture</li>
                        <li class="flex items-center gap-2"><i data-lucide="eye" class="w-3.5 h-3.5 text-emerald-400"></i> Computer Vision 9Router AI</li>
                        <li class="flex items-center gap-2"><i data-lucide="database" class="w-3.5 h-3.5 text-emerald-400"></i> Master Nutrisi & Kafein</li>
                        <li class="flex items-center gap-2"><i data-lucide="sparkles" class="w-3.5 h-3.5 text-champagne-400"></i> Asisten Gizi AI Chatbot</li>
                    </ul>
                </div>
            </div>
            <div class="pt-6 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-emerald-300/50">
                <span>© 2026 NutriScan AI. All rights reserved.</span>
                <span class="flex items-center gap-1.5 font-medium">Harmoni nutrisi alami & teknologi modern <i data-lucide="leaf" class="w-3.5 h-3.5 text-emerald-400"></i></span>
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
