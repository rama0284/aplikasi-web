@extends('layouts.app')

@section('title', 'NutriScan AI — Smart Nutrition Dashboard')
@section('page_title', 'Dashboard Gizi & Kalori')

@section('content')
<div class="space-y-6 sm:space-y-8">

    {{-- ══════════════ 1. HERO BENTO BANNER ══════════════ --}}
    <div class="relative overflow-hidden p-6 sm:p-9 rounded-[2.5rem] text-white shadow-xl border border-emerald-600/30">
        <img src="{{ asset('images/hero/hero-food.jpg') }}" alt="Makanan sehat" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-forest-950 via-forest-900/95 to-emerald-950/80"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-3 max-w-xl">
                <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-emerald-900/70 text-emerald-200 text-xs font-bold backdrop-blur-md border border-emerald-500/40 font-display">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                    <span>NutriScan AI Active • Target Kalori Personal</span>
                </div>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black tracking-tight flex items-center gap-2 font-display">
                    <span id="greetingPrefix">Halo</span>, {{ Auth::user()->name }}! 👋
                </h2>
                <p class="text-xs sm:text-sm text-emerald-100/80 leading-relaxed font-normal">
                    @if($caloriePercent < 50)
                        Awali hari dengan asupan gizi seimbang. Penuhi sarapan kaya protein untuk energi stabil sepanjang hari.
                    @elseif($caloriePercent <= 90)
                        Bagus sekali! Asupan nutrisi harian Anda mendekati target optimal secara teratur dan presisi.
                    @else
                        Target kalori harian Anda telah tercapai! Tetap jaga hidrasi optimal dan cukupi istirahat berkualitas.
                    @endif
                </p>
                <div class="pt-1 flex items-center gap-3">
                    <button type="button" onclick="triggerCelebrationConfetti()" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-emerald-100 text-xs font-bold backdrop-blur-md border border-white/20 transition-all">
                        <span>Rayakan Hari Ini</span>
                        <span>🎉</span>
                    </button>
                    <span class="text-xs text-champagne-300 font-bold flex items-center gap-1.5 font-display">
                        <i data-lucide="flame" class="w-3.5 h-3.5 text-amber-400 fill-amber-400"></i>
                        <span>Streak 3 Hari Disiplin</span>
                    </span>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row md:flex-col lg:flex-row items-stretch sm:items-center gap-3">
                <a href="{{ route('scanner.index') }}" class="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-2xl bg-white text-forest-950 font-black text-sm hover:bg-cream-100 hover:scale-[1.02] transition-all shadow-xl font-display">
                    <i data-lucide="scan" class="w-4 h-4 text-emerald-700"></i>
                    <span>Scan Makanan AI</span>
                </a>
                <a href="{{ route('foods.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-2xl bg-emerald-900/80 hover:bg-emerald-800 text-white font-bold text-sm border border-emerald-500/40 backdrop-blur-md transition-all font-display">
                    <i data-lucide="database" class="w-4 h-4 text-emerald-300"></i>
                    <span>Katalog {{ $totalFoodsCount }} Makanan</span>
                </a>
            </div>
        </div>
    </div>

    {{-- ══════════════ 2. BENTO ROW: CALORIE GAUGE & MACROS ══════════════ --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 lg:gap-6 items-stretch">
        
        {{-- Calorie Gauge Card (5 cols) --}}
        <div class="xl:col-span-5 aesthetic-card rounded-[2.5rem] p-6 sm:p-8 flex flex-col justify-between relative overflow-hidden group min-h-[430px]">
            <div class="absolute -right-12 -top-12 w-48 h-48 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none group-hover:bg-emerald-500/15 transition-all"></div>

            <div class="flex items-center justify-between mb-4 relative z-10">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-emerald-800 font-display">Konsumsi Energi Harian</span>
                    <h3 class="text-lg font-black text-forest-950 font-display">Kalori Hari Ini</h3>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-black shadow-xs border font-display {{ $caloriePercent > 100 ? 'bg-rose-100 text-rose-800 border-rose-200' : 'bg-emerald-100 text-emerald-900 border-emerald-300' }}">
                    {{ $caloriePercent }}% Target
                </span>
            </div>

            {{-- Progress Circle / Big Apple-style Fitness Ring --}}
            <div class="my-auto py-5 text-center relative z-10">
                <div class="relative inline-flex items-center justify-center">
                    <svg class="w-52 h-52 -rotate-90 transform" viewBox="0 0 120 120">
                        <defs>
                            <linearGradient id="calorieRingGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#34d399" />
                                <stop offset="50%" stop-color="#10b981" />
                                <stop offset="100%" stop-color="#047857" />
                            </linearGradient>
                            <filter id="calorieGlow" x="-20%" y="-20%" width="140%" height="140%">
                                <feGaussianBlur stdDeviation="3" result="blur" />
                                <feComposite in="SourceGraphic" in2="blur" operator="over" />
                            </filter>
                        </defs>
                        <circle cx="60" cy="60" r="50" stroke="#f1eee7" stroke-width="8.5" fill="transparent" />
                        <circle cx="60" cy="60" r="50" stroke="url(#calorieRingGradient)" stroke-width="8.5" stroke-linecap="round" fill="transparent"
                            stroke-dasharray="{{ 2 * 3.14159 * 50 }}"
                            stroke-dashoffset="{{ (2 * 3.14159 * 50) * (1 - ($caloriePercent / 100)) }}"
                            class="transition-all duration-1000 ease-out"
                            style="filter: drop-shadow(0 4px 12px rgba(16, 185, 129, 0.35));" />
                    </svg>
                    <div class="absolute flex flex-col items-center">
                        <span class="text-4xl sm:text-5xl font-black text-forest-950 font-display tracking-tight">{{ number_format($totalCalories, 0) }}</span>
                        <span class="text-[11px] font-bold text-charcoal-muted uppercase tracking-wider mt-0.5 font-display">dari {{ number_format($calorieGoal, 0) }} kkal</span>
                    </div>
                </div>

                <div class="mt-5 flex items-center justify-center gap-7 text-xs">
                    <div class="text-center">
                        <span class="text-[10px] font-extrabold text-charcoal-light uppercase tracking-wider block font-display">Sudah Masuk</span>
                        <strong class="text-forest-950 font-black text-base font-display">{{ number_format($totalCalories, 0) }} <span class="text-xs font-semibold text-charcoal-muted">kkal</span></strong>
                    </div>
                    <div class="h-8 w-px bg-cream-300"></div>
                    <div class="text-center">
                        <span class="text-[10px] font-extrabold text-charcoal-light uppercase tracking-wider block font-display">Sisa Alokasi</span>
                        <strong class="text-emerald-800 font-black text-base font-display">{{ number_format($remainingCalories, 0) }} <span class="text-xs font-semibold text-charcoal-muted">kkal</span></strong>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-cream-300/80 flex items-center justify-between text-xs relative z-10">
                <span class="text-charcoal-muted font-medium">Berdasarkan profil diet:</span>
                <a href="{{ route('profile.index') }}" class="font-bold text-emerald-800 hover:text-forest-950 flex items-center gap-1 group font-display">
                    <span>Sesuaikan Target</span>
                    <i data-lucide="chevron-right" class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform text-emerald-700"></i>
                </a>
            </div>
        </div>

        {{-- Macro Nutrients Cards (7 cols) --}}
        <div class="xl:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
            
            {{-- Protein Card (Sapphire Jewel) --}}
            <div class="p-6 rounded-[2rem] aesthetic-card flex flex-col justify-between hover:border-blue-400 group">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-700 text-white flex items-center justify-center shadow-md shadow-blue-500/20 group-hover:scale-105 transition-transform border border-blue-400/30">
                                <i data-lucide="dumbbell" class="w-4 h-4 text-blue-100"></i>
                            </div>
                            <span class="font-black text-xs text-blue-950 uppercase tracking-wider font-display">Protein</span>
                        </div>
                        <span class="text-xs font-black px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-800 border border-blue-200 font-display">{{ $proteinPercent }}%</span>
                    </div>

                    <div class="my-3">
                        <div class="flex items-baseline gap-1.5">
                            <span class="text-2xl font-black text-forest-950 font-display">{{ $totalProtein }}g</span>
                            <span class="text-xs font-bold text-charcoal-light">/ {{ $proteinGoal }}g target</span>
                        </div>
                        <div class="mt-3 h-2.5 w-full bg-blue-100/70 rounded-full overflow-hidden p-0.5">
                            <div class="h-full bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full transition-all duration-1000 shadow-sm" style="width: {{ min(100, $proteinPercent) }}%"></div>
                        </div>
                    </div>
                </div>
                <p class="text-[11px] text-charcoal-muted font-normal pt-2.5 border-t border-cream-300/80">
                    Fondasi perbaikan jaringan & pembentukan otot.
                </p>
            </div>

            {{-- Carbohydrates Card (Warm Citrine Jewel) --}}
            <div class="p-6 rounded-[2rem] aesthetic-card flex flex-col justify-between hover:border-amber-400 group">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-amber-400 to-amber-600 text-white flex items-center justify-center shadow-md shadow-amber-500/20 group-hover:scale-105 transition-transform border border-amber-300/40">
                                <i data-lucide="wheat" class="w-4 h-4 text-amber-100"></i>
                            </div>
                            <span class="font-black text-xs text-amber-950 uppercase tracking-wider font-display">Karbohidrat</span>
                        </div>
                        <span class="text-xs font-black px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900 border border-amber-200 font-display">{{ $carbsPercent }}%</span>
                    </div>

                    <div class="my-3">
                        <div class="flex items-baseline gap-1.5">
                            <span class="text-2xl font-black text-forest-950 font-display">{{ $totalCarbs }}g</span>
                            <span class="text-xs font-bold text-charcoal-light">/ {{ $carbsGoal }}g target</span>
                        </div>
                        <div class="mt-3 h-2.5 w-full bg-amber-100/70 rounded-full overflow-hidden p-0.5">
                            <div class="h-full bg-gradient-to-r from-amber-400 to-amber-600 rounded-full transition-all duration-1000 shadow-sm" style="width: {{ min(100, $carbsPercent) }}%"></div>
                        </div>
                    </div>
                </div>
                <p class="text-[11px] text-charcoal-muted font-normal pt-2.5 border-t border-cream-300/80">
                    Bahan bakar energi utama sel otak & aktivitas harian.
                </p>
            </div>

            {{-- Fat Card (Rose Ruby Jewel) --}}
            <div class="p-6 rounded-[2rem] aesthetic-card flex flex-col justify-between hover:border-rose-400 group">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-rose-500 to-rose-700 text-white flex items-center justify-center shadow-md shadow-rose-500/20 group-hover:scale-105 transition-transform border border-rose-300/40">
                                <i data-lucide="flame" class="w-4 h-4 text-rose-100"></i>
                            </div>
                            <span class="font-black text-xs text-rose-950 uppercase tracking-wider font-display">Lemak Sehat</span>
                        </div>
                        <span class="text-xs font-black px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-800 border border-rose-200 font-display">{{ $fatPercent }}%</span>
                    </div>

                    <div class="my-3">
                        <div class="flex items-baseline gap-1.5">
                            <span class="text-2xl font-black text-forest-950 font-display">{{ $totalFat }}g</span>
                            <span class="text-xs font-bold text-charcoal-light">/ {{ $fatGoal }}g target</span>
                        </div>
                        <div class="mt-3 h-2.5 w-full bg-rose-100/70 rounded-full overflow-hidden p-0.5">
                            <div class="h-full bg-gradient-to-r from-rose-500 to-rose-700 rounded-full transition-all duration-1000 shadow-sm" style="width: {{ min(100, $fatPercent) }}%"></div>
                        </div>
                    </div>
                </div>
                <p class="text-[11px] text-charcoal-muted font-normal pt-2.5 border-t border-cream-300/80">
                    Mendukung hormon seimbang & penyerapan vitamin.
                </p>
            </div>

            {{-- Fiber Card (Jade Emerald Jewel) --}}
            <div class="p-6 rounded-[2rem] aesthetic-card flex flex-col justify-between hover:border-emerald-400 group">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-emerald-600 to-forest-850 text-white flex items-center justify-center shadow-md shadow-emerald-500/20 group-hover:scale-105 transition-transform border border-emerald-400/40">
                                <i data-lucide="apple" class="w-4 h-4 text-emerald-100"></i>
                            </div>
                            <span class="font-black text-xs text-emerald-950 uppercase tracking-wider font-display">Serat Alami</span>
                        </div>
                        <span class="text-xs font-black px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-900 border border-emerald-300 font-display">Optimal</span>
                    </div>

                    <div class="my-3">
                        <div class="flex items-baseline gap-1.5">
                            <span class="text-2xl font-black text-forest-950 font-display">{{ $totalFiber }}g</span>
                            <span class="text-xs font-bold text-charcoal-light">konsumsi hari ini</span>
                        </div>
                        <div class="mt-3 h-2.5 w-full bg-emerald-100/70 rounded-full overflow-hidden p-0.5">
                            <div class="h-full bg-gradient-to-r from-emerald-600 to-teal-600 rounded-full transition-all duration-1000 shadow-sm" style="width: {{ min(100, round(($totalFiber / 25) * 100)) }}%"></div>
                        </div>
                    </div>
                </div>
                <p class="text-[11px] text-charcoal-muted font-normal pt-2.5 border-t border-cream-300/80">
                    Menjaga mikrobioma usus & kestabilan gula darah.
                </p>
            </div>
        </div>
    </div>

    {{-- ══════════════ 3. INTERACTIVE HYDRATION TRACKER & DAILY NUTRITION TIP ══════════════ --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 lg:gap-6">

         {{-- Hydration Tracker Card (7 cols) --}}
        <div class="xl:col-span-7 aesthetic-card rounded-[2.5rem] p-6 sm:p-8 flex flex-col justify-between relative overflow-hidden">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-2xl bg-cyan-100/90 text-cyan-800 flex items-center justify-center shadow-xs border border-cyan-200">
                        <i data-lucide="droplet" class="w-5 h-5 fill-cyan-500 text-cyan-600"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-forest-950 flex items-center gap-2 font-display">
                            <span>Pelacak Hidrasi & Air Minum</span>
                            <span class="text-[9px] font-extrabold px-2 py-0.5 rounded-full bg-cyan-100 text-cyan-900 uppercase tracking-widest border border-cyan-200">Interaktif</span>
                        </h3>
                        <p class="text-xs text-charcoal-muted">Target minimal 2.000 ml (8 gelas) sehari untuk metabolisme dan fungsi ginjal optimal.</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="text-xl font-black text-cyan-950 font-display" id="waterAmountText">0 ml</span>
                    <span class="block text-[10px] font-bold text-charcoal-light font-display">dari 2.000 ml</span>
                </div>
            </div>

            {{-- 8 Interactive Glasses --}}
            <div class="my-3 py-2">
                <div class="grid grid-cols-4 sm:grid-cols-8 gap-2.5" id="waterGlassesContainer">
                    @for($g = 1; $g <= 8; $g++)
                        <button type="button" onclick="setWaterGlass({{ $g }})"
                            class="water-glass-btn flex flex-col items-center justify-center p-2.5 rounded-2xl border-2 transition-all group"
                            id="glass-{{ $g }}"
                            title="Gelas {{ $g }} ({{ $g * 250 }} ml)">
                            <div class="w-7 h-9 rounded-b-xl rounded-t-sm border-2 border-stone-300 relative overflow-hidden flex items-end justify-center group-hover:scale-105 transition-transform bg-stone-100">
                                <div class="water-fill w-full bg-gradient-to-t from-cyan-600 to-cyan-400 transition-all duration-500 h-0" id="glass-fill-{{ $g }}"></div>
                            </div>
                            <span class="text-[10px] font-bold text-charcoal-light mt-1.5 font-display">{{ $g * 250 }}ml</span>
                        </button>
                    @endfor
                </div>
            </div>

            {{-- Controls & Progress --}}
            <div class="pt-3.5 border-t border-cream-300/80 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <button type="button" onclick="addWater(250)" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gradient-to-r from-cyan-700 to-cyan-600 hover:from-cyan-800 hover:to-cyan-700 text-white font-bold text-xs shadow-xs transition">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>+1 Gelas (250 ml)</span>
                    </button>
                    <button type="button" onclick="addWater(-250)" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-cream-200 hover:bg-cream-300 text-charcoal font-bold text-xs transition border border-cream-300">
                        <i data-lucide="minus" class="w-3.5 h-3.5"></i>
                        <span>Kurang</span>
                    </button>
                    <button type="button" onclick="resetWater()" class="text-charcoal-light hover:text-charcoal text-[11px] font-semibold underline px-1">
                        Reset
                    </button>
                </div>
                <div class="text-xs font-semibold text-cyan-900" id="hydrationStatusMsg">
                    💧 Klik gelas atau tombol untuk menambah asupan air minum
                </div>
            </div>
        </div>

        {{-- Interactive Daily Nutrition Tip Card (5 cols) --}}
        <div class="xl:col-span-5 bg-gradient-to-br from-forest-950 via-forest-900 to-emerald-950 text-white rounded-[2.5rem] p-7 sm:p-8 shadow-xl flex flex-col justify-between border border-emerald-600/30 relative overflow-hidden">
            <div class="absolute -right-8 -bottom-8 w-40 h-40 bg-emerald-400/10 rounded-full blur-2xl pointer-events-none"></div>

            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="inline-flex items-center gap-1.5 text-[10px] font-extrabold uppercase px-3 py-1 rounded-full bg-emerald-900/80 text-champagne-300 border border-emerald-700/50 font-display">
                        <i data-lucide="sparkles" class="w-3 h-3 text-amber-300"></i>
                        <span>Fakta Nutrisi Sains</span>
                    </span>
                    <button type="button" onclick="rotateNutritionTip()" class="inline-flex items-center gap-1.5 text-[11px] font-bold text-emerald-200 hover:text-white bg-white/10 hover:bg-white/20 px-3 py-1.5 rounded-xl transition border border-white/15 backdrop-blur-md">
                        <i data-lucide="refresh-cw" class="w-3 h-3"></i>
                        <span>Tip Lain</span>
                    </button>
                </div>

                <h4 class="text-lg font-black text-white tracking-tight mb-2.5 font-display" id="tipTitle">Konsumsi Serat Saat Sarapan</h4>
                <p class="text-xs sm:text-sm text-emerald-100/80 leading-relaxed font-normal" id="tipBody">
                    Memulai pagi dengan asupan serat (seperti oatmeal, sayur, atau buah) memperlambat lonjakan insulin dan memberi rasa kenyang stabil hingga waktu makan siang.
                </p>
            </div>

            <div class="pt-4 mt-4 border-t border-emerald-800/80 flex items-center justify-between text-xs text-emerald-200/70">
                <span id="tipSource">Acuan: Dietary Guidelines & Kemenkes RI</span>
                <a href="{{ route('assistant.index') }}" class="text-xs font-bold text-white hover:text-champagne-300 underline font-display">
                    Tanya AI Lebih Lanjut →
                </a>
            </div>
        </div>
    </div>

    {{-- ══════════════ 4. QUICK ACTIONS BAR ══════════════ --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <a href="{{ route('scanner.index') }}" class="group p-4 rounded-3xl aesthetic-card hover:border-emerald-500/50 flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-forest-900 to-emerald-800 text-white flex items-center justify-center shadow-lg shadow-forest-950/20 group-hover:scale-110 transition-transform duration-300 border border-emerald-600/30">
                <i data-lucide="camera" class="w-5 h-5 text-emerald-300"></i>
            </div>
            <div>
                <h4 class="font-black text-sm text-forest-950 group-hover:text-emerald-800 font-display">Scan AI</h4>
                <p class="text-[11px] text-charcoal-muted">Deteksi foto piring</p>
            </div>
        </a>

        <a href="{{ route('diary.index') }}" class="group p-4 rounded-3xl aesthetic-card hover:border-blue-500/50 flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-700 to-indigo-900 text-white flex items-center justify-center shadow-lg shadow-blue-900/20 group-hover:scale-110 transition-transform duration-300 border border-blue-400/30">
                <i data-lucide="book-open" class="w-5 h-5 text-blue-200"></i>
            </div>
            <div>
                <h4 class="font-black text-sm text-forest-950 group-hover:text-blue-800 font-display">Jurnal Makan</h4>
                <p class="text-[11px] text-charcoal-muted">Catat konsumsi harian</p>
            </div>
        </a>

        <a href="{{ route('foods.create') }}" class="group p-4 rounded-3xl aesthetic-card hover:border-amber-500/50 flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-600 to-amber-800 text-white flex items-center justify-center shadow-lg shadow-amber-900/20 group-hover:scale-110 transition-transform duration-300 border border-amber-400/30">
                <i data-lucide="plus-circle" class="w-5 h-5 text-amber-200"></i>
            </div>
            <div>
                <h4 class="font-black text-sm text-forest-950 group-hover:text-amber-800 font-display">Entri Baru</h4>
                <p class="text-[11px] text-charcoal-muted">Tambah ke database</p>
            </div>
        </a>

        <a href="{{ route('assistant.index') }}" class="group p-4 rounded-3xl aesthetic-card hover:border-teal-500/50 flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-teal-700 to-forest-850 text-white flex items-center justify-center shadow-lg shadow-teal-900/20 group-hover:scale-110 transition-transform duration-300 border border-teal-500/30">
                <i data-lucide="bot" class="w-5 h-5 text-teal-200"></i>
            </div>
            <div>
                <h4 class="font-black text-sm text-forest-950 group-hover:text-teal-800 font-display">Asisten AI</h4>
                <p class="text-[11px] text-charcoal-muted">Konsultasi gizi cerdas</p>
            </div>
        </a>
    </div>

    {{-- ══════════════ 5. BENTO ROW: TODAY'S MEAL TIMELINE & 7-DAY TRENDS ══════════════ --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 lg:gap-6">
        
        {{-- Today's Meals Timeline (7 cols) --}}
        <div class="xl:col-span-7 aesthetic-card rounded-[2.5rem] p-6 sm:p-8 space-y-6">
            <div class="flex items-center justify-between pb-4 border-b border-cream-300/80">
                <div>
                    <h3 class="font-black text-base text-forest-950 flex items-center gap-2 font-display">
                        <i data-lucide="clock" class="w-4 h-4 text-emerald-700"></i>
                        <span>Menu & Jurnal Hari Ini</span>
                    </h3>
                    <p class="text-xs text-charcoal-muted">Riwayat sarapan, makan siang, malam, dan camilan terdaftar.</p>
                </div>
                <a href="{{ route('diary.index') }}" class="text-xs font-bold text-emerald-800 hover:text-forest-950 flex items-center gap-1 group font-display">
                    <span>Buka Jurnal Lengkap</span>
                    <i data-lucide="chevron-right" class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform text-emerald-700"></i>
                </a>
            </div>

            {{-- 4 Meal Times Container --}}
            <div class="space-y-4">
                
                {{-- Sarapan --}}
                <div class="p-5 rounded-2xl bg-cream-100/90 border border-cream-300/80 hover:border-emerald-400/50 transition-colors">
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="text-xs font-black text-forest-950 uppercase flex items-center gap-2 font-display">
                            <span>🍳 Sarapan Pagi</span>
                            <span class="text-[10px] font-bold text-charcoal-muted font-sans">({{ $groupedMeals['sarapan']->count() }} hidangan)</span>
                        </span>
                        <span class="text-xs font-black text-emerald-900 px-2.5 py-0.5 rounded-full bg-emerald-100/80 border border-emerald-200 font-display">
                            {{ number_format($groupedMeals['sarapan']->sum('calories'), 0) }} kkal
                        </span>
                    </div>

                    @forelse($groupedMeals['sarapan'] as $item)
                        <div class="flex items-center gap-3 py-2.5 text-xs border-t border-cream-300/60 first:border-0">
                            <img src="{{ $item->image_url }}" alt="{{ $item->display_name }}" class="w-11 h-11 rounded-xl object-cover border border-cream-300 flex-shrink-0 shadow-xs">
                            <div class="flex-1 min-w-0">
                                <span class="font-bold text-forest-950 block truncate">{{ $item->display_name }}</span>
                                <span class="text-[11px] text-charcoal-muted">Porsi: {{ $item->portion_grams }}g</span>
                            </div>
                            <span class="font-black text-forest-950 font-display">{{ number_format($item->calories, 0) }} kkal</span>
                        </div>
                    @empty
                        <p class="text-xs text-charcoal-light py-1.5 italic">Belum ada makanan sarapan yang dicatat hari ini.</p>
                    @endforelse
                </div>

                {{-- Makan Siang --}}
                <div class="p-5 rounded-2xl bg-cream-100/90 border border-cream-300/80 hover:border-emerald-400/50 transition-colors">
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="text-xs font-black text-forest-950 uppercase flex items-center gap-2 font-display">
                            <span>🍛 Makan Siang</span>
                            <span class="text-[10px] font-bold text-charcoal-muted font-sans">({{ $groupedMeals['makan_siang']->count() }} hidangan)</span>
                        </span>
                        <span class="text-xs font-black text-emerald-900 px-2.5 py-0.5 rounded-full bg-emerald-100/80 border border-emerald-200 font-display">
                            {{ number_format($groupedMeals['makan_siang']->sum('calories'), 0) }} kkal
                        </span>
                    </div>

                    @forelse($groupedMeals['makan_siang'] as $item)
                        <div class="flex items-center gap-3 py-2.5 text-xs border-t border-cream-300/60 first:border-0">
                            <img src="{{ $item->image_url }}" alt="{{ $item->display_name }}" class="w-11 h-11 rounded-xl object-cover border border-cream-300 flex-shrink-0 shadow-xs">
                            <div class="flex-1 min-w-0">
                                <span class="font-bold text-forest-950 block truncate">{{ $item->display_name }}</span>
                                <span class="text-[11px] text-charcoal-muted">Porsi: {{ $item->portion_grams }}g</span>
                            </div>
                            <span class="font-black text-forest-950 font-display">{{ number_format($item->calories, 0) }} kkal</span>
                        </div>
                    @empty
                        <p class="text-xs text-charcoal-light py-1.5 italic">Belum ada makanan siang yang dicatat hari ini.</p>
                    @endforelse
                </div>

                {{-- Makan Malam --}}
                <div class="p-5 rounded-2xl bg-cream-100/90 border border-cream-300/80 hover:border-emerald-400/50 transition-colors">
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="text-xs font-black text-forest-950 uppercase flex items-center gap-2 font-display">
                            <span>🍲 Makan Malam</span>
                            <span class="text-[10px] font-bold text-charcoal-muted font-sans">({{ $groupedMeals['makan_malam']->count() }} hidangan)</span>
                        </span>
                        <span class="text-xs font-black text-emerald-900 px-2.5 py-0.5 rounded-full bg-emerald-100/80 border border-emerald-200 font-display">
                            {{ number_format($groupedMeals['makan_malam']->sum('calories'), 0) }} kkal
                        </span>
                    </div>

                    @forelse($groupedMeals['makan_malam'] as $item)
                        <div class="flex items-center gap-3 py-2.5 text-xs border-t border-cream-300/60 first:border-0">
                            <img src="{{ $item->image_url }}" alt="{{ $item->display_name }}" class="w-11 h-11 rounded-xl object-cover border border-cream-300 flex-shrink-0 shadow-xs">
                            <div class="flex-1 min-w-0">
                                <span class="font-bold text-forest-950 block truncate">{{ $item->display_name }}</span>
                                <span class="text-[11px] text-charcoal-muted">Porsi: {{ $item->portion_grams }}g</span>
                            </div>
                            <span class="font-black text-forest-950 font-display">{{ number_format($item->calories, 0) }} kkal</span>
                        </div>
                    @empty
                        <p class="text-xs text-charcoal-light py-1.5 italic">Belum ada makanan malam yang dicatat hari ini.</p>
                    @endforelse
                </div>

                {{-- Camilan --}}
                <div class="p-5 rounded-2xl bg-cream-100/90 border border-cream-300/80 hover:border-emerald-400/50 transition-colors">
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="text-xs font-black text-forest-950 uppercase flex items-center gap-2 font-display">
                            <span>🥪 Camilan & Minuman Sehat</span>
                            <span class="text-[10px] font-bold text-charcoal-muted font-sans">({{ $groupedMeals['camilan']->count() }} hidangan)</span>
                        </span>
                        <span class="text-xs font-black text-emerald-900 px-2.5 py-0.5 rounded-full bg-emerald-100/80 border border-emerald-200 font-display">
                            {{ number_format($groupedMeals['camilan']->sum('calories'), 0) }} kkal
                        </span>
                    </div>

                    @forelse($groupedMeals['camilan'] as $item)
                        <div class="flex items-center gap-3 py-2.5 text-xs border-t border-cream-300/60 first:border-0">
                            <img src="{{ $item->image_url }}" alt="{{ $item->display_name }}" class="w-11 h-11 rounded-xl object-cover border border-cream-300 flex-shrink-0 shadow-xs">
                            <div class="flex-1 min-w-0">
                                <span class="font-bold text-forest-950 block truncate">{{ $item->display_name }}</span>
                                <span class="text-[11px] text-charcoal-muted">Porsi: {{ $item->portion_grams }}g</span>
                            </div>
                            <span class="font-black text-forest-950 font-display">{{ number_format($item->calories, 0) }} kkal</span>
                        </div>
                    @empty
                        <p class="text-xs text-charcoal-light py-1.5 italic">Belum ada camilan yang dicatat hari ini.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- 7-Day Trend Chart & Food DB Recommendations (5 cols) --}}
        <div class="xl:col-span-5 space-y-6">
            
            {{-- Chart Card --}}
            <div class="aesthetic-card rounded-[2.5rem] p-7 space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-cream-300/80 flex-wrap gap-2">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-emerald-800 font-display">Tren Konsumsi 7 Hari</span>
                        <h3 class="text-base font-black text-forest-950 font-display" id="chartHeading">Asupan Kalori Harian</h3>
                    </div>
                    {{-- Interactive Metric Switcher Tabs --}}
                    <div class="flex items-center gap-1 bg-cream-200/90 p-1 rounded-xl border border-cream-300 text-xs font-display">
                        <button type="button" id="tabChartCal" onclick="switchChartMetric('calories')"
                            class="px-3 py-1.5 rounded-lg font-bold transition bg-gradient-to-r from-forest-900 to-emerald-900 text-white shadow-xs">
                            Kalori
                        </button>
                        <button type="button" id="tabChartProt" onclick="switchChartMetric('protein')"
                            class="px-3 py-1.5 rounded-lg font-bold transition text-charcoal-muted hover:text-forest-950">
                            Protein
                        </button>
                    </div>
                </div>

                <div class="h-60">
                    <canvas id="weeklyChart"></canvas>
                </div>
            </div>

            {{-- Recommended Healthy Foods from DB --}}
            <div class="aesthetic-card rounded-[2.5rem] p-7 space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-cream-300/80">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-emerald-800 font-display">Rekomendasi Menu Sehat</span>
                        <h4 class="text-base font-black text-forest-950 font-display">Pilihan Bergizi Tinggi</h4>
                    </div>
                    <a href="{{ route('foods.index') }}" class="text-xs font-bold text-emerald-800 hover:text-forest-950 flex items-center gap-1 group font-display">
                        <span>Lihat Semua</span>
                        <i data-lucide="chevron-right" class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform text-emerald-700"></i>
                    </a>
                </div>

                <div class="space-y-3">
                    @foreach($recommendedFoods as $rec)
                    <div class="p-3.5 rounded-2xl bg-cream-100/90 border border-cream-300/80 hover:border-emerald-400/60 hover:bg-white transition-all duration-200 flex items-center justify-between group">
                        <div class="flex items-center gap-3.5">
                            <img src="{{ $rec->imageUrl() }}" alt="{{ $rec->name }}" class="w-12 h-12 rounded-xl object-cover border border-cream-300 flex-shrink-0 group-hover:scale-105 transition-transform shadow-xs">
                            <div>
                                <h5 class="text-xs font-black text-forest-950 line-clamp-1 font-display">
                                    <a href="{{ route('foods.show', $rec->id) }}" class="hover:text-emerald-800">{{ $rec->name }}</a>
                                </h5>
                                <p class="text-[11px] text-charcoal-muted mt-0.5">
                                    {{ number_format($rec->calories_per_100g, 0) }} kkal • {{ $rec->protein_per_100g }}g protein
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('foods.show', $rec->id) }}" class="p-2 rounded-xl bg-white text-forest-950 hover:bg-emerald-100 hover:text-emerald-900 border border-cream-300 shadow-xs transition" title="Lihat Nilai Gizi">
                            <i data-lucide="chevron-right" class="w-4 h-4 text-emerald-700"></i>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ══════════════ DASHBOARD INTERACTION & CHART LOGIC ══════════════ --}}
<script>
let dashboardChart = null;
const chartLabels = {!! json_encode($chartLabels) !!};
const chartCalories = {!! json_encode($chartCalories) !!};
const chartProtein = {!! json_encode($chartProtein) !!};

/* ══════════════ 1. Dynamic Greeting Based on Time ══════════════ */
function updateDynamicGreeting() {
    const hour = new Date().getHours();
    const prefixEl = document.getElementById('greetingPrefix');
    if (!prefixEl) return;

    if (hour >= 4 && hour < 11) {
        prefixEl.textContent = 'Selamat Pagi';
    } else if (hour >= 11 && hour < 15) {
        prefixEl.textContent = 'Selamat Siang';
    } else if (hour >= 15 && hour < 18) {
        prefixEl.textContent = 'Selamat Sore';
    } else {
        prefixEl.textContent = 'Selamat Malam';
    }
}

/* ══════════════ 2. Confetti Celebration ══════════════ */
function triggerCelebrationConfetti() {
    if (typeof confetti === 'function') {
        confetti({
            particleCount: 80,
            spread: 70,
            origin: { y: 0.6 },
            colors: ['#10b981', '#059669', '#3b82f6', '#f59e0b', '#84cc16']
        });
    }
    if (window.playNutriSound) {
        window.playNutriSound('celebrate');
    }
    if (window.showNutriToast) {
        window.showNutriToast('Semangat Sehat!', 'Pilihan gizi seimbang Anda hari ini membangun tubuh lebih kuat!', 'success');
    }
}

/* ══════════════ 3. Interactive Hydration Tracker ══════════════ */
const WATER_KEY = 'nutriscan_water_' + new Date().toISOString().split('T')[0];
let currentWater = parseInt(localStorage.getItem(WATER_KEY) || '0', 10);

function renderWaterUI() {
    const amountText = document.getElementById('waterAmountText');
    const statusMsg = document.getElementById('hydrationStatusMsg');
    if (amountText) amountText.textContent = currentWater.toLocaleString('id-ID') + ' ml';

    const glassesFilled = Math.min(8, Math.floor(currentWater / 250));

    for (let g = 1; g <= 8; g++) {
        const btn = document.getElementById('glass-' + g);
        const fill = document.getElementById('glass-fill-' + g);
        if (!btn || !fill) continue;

        if (g <= glassesFilled) {
            fill.style.height = '100%';
            btn.classList.add('border-cyan-500', 'bg-cyan-50/80');
            btn.classList.remove('border-stone-200');
        } else {
            fill.style.height = '0%';
            btn.classList.remove('border-cyan-500', 'bg-cyan-50/80');
            btn.classList.add('border-stone-200');
        }
    }

    if (statusMsg) {
        if (currentWater >= 2000) {
            statusMsg.innerHTML = '🎉 <strong class="text-cyan-900">Target 2.000 ml tercapai sempurna!</strong> Tubuh terhidrasi optimal.';
        } else if (currentWater >= 1000) {
            statusMsg.innerHTML = '💧 Hebat! Sudah ' + currentWater + ' ml tercapai. Sedikit lagi menuju 2.000 ml.';
        } else {
            statusMsg.innerHTML = '💧 Klik gelas atau tombol untuk menambah air minum hari ini.';
        }
    }
}

function addWater(amount) {
    const prev = currentWater;
    currentWater = Math.max(0, Math.min(3000, currentWater + amount));
    localStorage.setItem(WATER_KEY, currentWater);
    renderWaterUI();

    if (amount > 0 && window.playNutriSound) {
        window.playNutriSound('water');
    }

    if (currentWater >= 2000 && prev < 2000) {
        triggerCelebrationConfetti();
        if (window.showNutriToast) {
            window.showNutriToast('Target Hidrasi Tercapai! 💧', 'Selamat! Anda telah minum 2.000 ml air hari ini!', 'info');
        }
    }
}

function setWaterGlass(glassIndex) {
    const targetAmount = glassIndex * 250;
    currentWater = targetAmount;
    localStorage.setItem(WATER_KEY, currentWater);
    renderWaterUI();
    if (window.playNutriSound) window.playNutriSound('water');
    if (currentWater >= 2000) triggerCelebrationConfetti();
}

function resetWater() {
    currentWater = 0;
    localStorage.removeItem(WATER_KEY);
    renderWaterUI();
    if (window.playNutriSound) window.playNutriSound('pop');
}

/* ══════════════ 4. Nutrition Tips Rotator ══════════════ */
const NUTRITION_TIPS = [
    {
        title: "Perbanyak Protein Saat Sarapan",
        body: "Sarapan tinggi protein (telur, tempe, dada ayam) menurunkan hormon lapar ghrelin hingga 4 jam berikutnya dan menjaga fokus belajar/bekerja.",
        source: "American Journal of Clinical Nutrition"
    },
    {
        title: "Minum Air Sebelum Jam Makan",
        body: "Meminum 1 gelas air (250-300 ml) 30 menit sebelum makan membantu sistem cerna memproduksi enzim dan mencegah makan berlebih.",
        source: "Kemenkes RI & WHO Guidelines"
    },
    {
        title: "Piring Model T (Isi Piringku)",
        body: "Bagi piring Anda: 50% sayuran & buah segar, 25% sumber karbohidrat kompleks, dan 25% lauk protein berkualitas.",
        source: "Panduan Gizi Seimbang Kemenkes RI"
    },
    {
        title: "Manfaat Lemak Tak Jenuh",
        body: "Alpukat, minyak zaitun, dan kacang-kacangan mengandung asam lemak tak jenuh yang melindungi elastisitas pembuluh darah dan kesehatan jantung.",
        source: "Harvard T.H. Chan School of Public Health"
    },
    {
        title: "Waktu Istirahat & Sintesis Otot",
        body: "Asupan protein setelah aktivitas fisik diproses paling optimal saat tidur berkualitas 7-8 jam per malam untuk pemulihan jaringan tubuh.",
        source: "Sports Medicine Research"
    }
];

let tipIndex = 0;
function rotateNutritionTip() {
    tipIndex = (tipIndex + 1) % NUTRITION_TIPS.length;
    const item = NUTRITION_TIPS[tipIndex];

    const titleEl = document.getElementById('tipTitle');
    const bodyEl = document.getElementById('tipBody');
    const sourceEl = document.getElementById('tipSource');

    if (titleEl && bodyEl) {
        titleEl.classList.add('opacity-0');
        bodyEl.classList.add('opacity-0');

        setTimeout(() => {
            titleEl.textContent = item.title;
            bodyEl.textContent = item.body;
            if (sourceEl) sourceEl.textContent = 'Acuan: ' + item.source;
            titleEl.classList.remove('opacity-0');
            bodyEl.classList.remove('opacity-0');
        }, 150);
    }
    if (window.playNutriSound) window.playNutriSound('pop');
}

/* ══════════════ 5. Interactive 7-Day Chart ══════════════ */
function initWeeklyChart() {
    const ctx = document.getElementById('weeklyChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 240);
    gradient.addColorStop(0, 'rgba(16, 185, 129, 0.35)');
    gradient.addColorStop(1, 'rgba(16, 185, 129, 0.00)');

    dashboardChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Asupan Kalori (kkal)',
                data: chartCalories,
                borderColor: '#10b981',
                backgroundColor: gradient,
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#072716',
                pointBorderColor: '#34d399',
                pointBorderWidth: 2.5,
                pointRadius: 4.5,
                pointHoverRadius: 7,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#072716',
                    titleColor: '#e6ca85',
                    titleFont: { size: 12, weight: 'bold', family: 'Outfit, sans-serif' },
                    bodyFont: { size: 12, family: 'Plus Jakarta Sans, sans-serif' },
                    padding: 12,
                    cornerRadius: 14,
                    borderColor: 'rgba(52, 211, 153, 0.3)',
                    borderWidth: 1,
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(221, 213, 193, 0.45)' },
                    ticks: { font: { size: 10, family: 'Outfit, sans-serif' }, color: '#738376' }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 10, family: 'Outfit, sans-serif' }, color: '#738376' }
                }
            }
        }
    });
}

function switchChartMetric(metric) {
    if (!dashboardChart) return;
    const tabCal = document.getElementById('tabChartCal');
    const tabProt = document.getElementById('tabChartProt');
    const heading = document.getElementById('chartHeading');
    const ctx = document.getElementById('weeklyChart').getContext('2d');

    if (metric === 'protein') {
        const protGrad = ctx.createLinearGradient(0, 0, 0, 240);
        protGrad.addColorStop(0, 'rgba(59, 130, 246, 0.35)');
        protGrad.addColorStop(1, 'rgba(59, 130, 246, 0.00)');

        dashboardChart.data.datasets[0].label = 'Asupan Protein (g)';
        dashboardChart.data.datasets[0].data = chartProtein;
        dashboardChart.data.datasets[0].borderColor = '#3b82f6';
        dashboardChart.data.datasets[0].backgroundColor = protGrad;
        dashboardChart.data.datasets[0].pointBackgroundColor = '#1e3a8a';
        dashboardChart.data.datasets[0].pointBorderColor = '#93c5fd';

        tabProt.className = 'px-3 py-1.5 rounded-lg font-bold transition bg-gradient-to-r from-blue-700 to-indigo-800 text-white shadow-xs';
        tabCal.className = 'px-3 py-1.5 rounded-lg font-bold transition text-charcoal-muted hover:text-forest-950';
        if (heading) heading.textContent = 'Asupan Protein Harian (gram)';
    } else {
        const calGrad = ctx.createLinearGradient(0, 0, 0, 240);
        calGrad.addColorStop(0, 'rgba(16, 185, 129, 0.35)');
        calGrad.addColorStop(1, 'rgba(16, 185, 129, 0.00)');

        dashboardChart.data.datasets[0].label = 'Asupan Kalori (kkal)';
        dashboardChart.data.datasets[0].data = chartCalories;
        dashboardChart.data.datasets[0].borderColor = '#10b981';
        dashboardChart.data.datasets[0].backgroundColor = calGrad;
        dashboardChart.data.datasets[0].pointBackgroundColor = '#072716';
        dashboardChart.data.datasets[0].pointBorderColor = '#34d399';

        tabCal.className = 'px-3 py-1.5 rounded-lg font-bold transition bg-gradient-to-r from-forest-900 to-emerald-900 text-white shadow-xs';
        tabProt.className = 'px-3 py-1.5 rounded-lg font-bold transition text-charcoal-muted hover:text-forest-950';
        if (heading) heading.textContent = 'Asupan Kalori Harian (kkal)';
    }
    dashboardChart.update();
    if (window.playNutriSound) window.playNutriSound('pop');
}

document.addEventListener('DOMContentLoaded', () => {
    updateDynamicGreeting();
    renderWaterUI();
    initWeeklyChart();
});
</script>
@endsection
