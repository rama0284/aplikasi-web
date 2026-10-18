@extends('layouts.guest')

@section('title', 'NutriScan AI — Kenali Makananmu, Ubah Kebiasaanmu')

@section('content')
<!-- ══════════════ HERO SECTION ══════════════ -->
<section class="relative overflow-hidden pt-12 pb-20 sm:pt-20 sm:pb-28">
    <!-- Ambient Botanical Orbs Background -->
    <div class="absolute -top-32 -left-32 w-[34rem] h-[34rem] bg-emerald-300/20 rounded-full blur-[110px] pointer-events-none"></div>
    <div class="absolute top-1/4 -right-32 w-[30rem] h-[30rem] bg-champagne-300/20 rounded-full blur-[110px] pointer-events-none"></div>
    <div class="absolute -bottom-20 left-1/3 w-[26rem] h-[26rem] bg-lime-300/15 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-center">
            <!-- Left: Headline & Call-to-Action (7 cols) -->
            <div class="lg:col-span-7 space-y-8 text-center lg:text-left animate-fade-up">
                <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full luxury-pill text-forest-950 text-xs font-bold shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                    <span class="tracking-wide">Next-Gen Vision AI 9Router & Data Nutrisi TKPI Kemenkes</span>
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight text-forest-950 leading-[1.08] text-balance font-display">
                    Harmoni Nutrisi Alami,
                    <span class="relative inline-block text-emerald-800">
                        Dipandu Cerdas.
                        <svg class="absolute -bottom-2 left-0 w-full h-3.5 text-champagne-400/80" viewBox="0 0 300 12" fill="none" preserveAspectRatio="none">
                            <path d="M2 9C60 3 140 2 298 7" stroke="currentColor" stroke-width="4.5" stroke-linecap="round"/>
                        </svg>
                    </span>
                </h1>

                <p class="text-base sm:text-lg text-charcoal-muted max-w-xl mx-auto lg:mx-0 leading-relaxed font-normal">
                    Cukup foto sepiring hidangan Anda. Vision AI mengenali jenis menu, menaksir porsi secara visual, dan menghitung kalori serta makronutrien dari basis data gizi medis terpercaya.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-2">
                    <a href="{{ route('register') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-8 py-4 rounded-2xl bg-gradient-to-r from-forest-900 via-emerald-900 to-forest-850 text-white font-extrabold shadow-xl shadow-forest-950/25 hover:shadow-emerald-900/35 hover:scale-[1.02] border border-emerald-600/40 transition-all duration-300">
                        <i data-lucide="camera" class="w-5 h-5 text-emerald-300"></i>
                        <span>Mulai Scan Makanan Gratis</span>
                    </a>
                    <a href="#cara-kerja" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-4 rounded-2xl luxury-card text-forest-950 font-bold hover:bg-white transition-all duration-200">
                        <span>Pelajari Cara Kerja</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 text-emerald-800"></i>
                    </a>
                </div>

                <!-- Stats High-Fashion Grid -->
                <div class="pt-8 grid grid-cols-3 gap-6 max-w-lg mx-auto lg:mx-0 border-t border-cream-400/70">
                    <div>
                        <p class="text-3xl sm:text-4xl font-black text-forest-950 font-display">24+</p>
                        <p class="text-[11px] font-bold text-charcoal-muted uppercase tracking-wider mt-0.5">Database Gizi</p>
                    </div>
                    <div>
                        <p class="text-3xl sm:text-4xl font-black text-emerald-800 font-display">96%</p>
                        <p class="text-[11px] font-bold text-charcoal-muted uppercase tracking-wider mt-0.5">Akurasi Visual</p>
                    </div>
                    <div>
                        <p class="text-3xl sm:text-4xl font-black text-champagne-600 font-display">4 Macros</p>
                        <p class="text-[11px] font-bold text-charcoal-muted uppercase tracking-wider mt-0.5">Presisi Medis</p>
                    </div>
                </div>
            </div>

            <!-- Right: Photo Presentation (5 cols) -->
            <div class="lg:col-span-5 relative">
                <div class="relative rounded-[2.5rem] overflow-hidden shadow-2xl shadow-forest-950/20 border-4 border-white/80 ring-1 ring-cream-400/80">
                    <img src="{{ asset('images/hero/hero-food.jpg') }}" alt="Aneka hidangan bergizi nusantara" class="w-full h-[28rem] object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-forest-950/80 via-transparent to-transparent"></div>

                    <!-- Floating AI Result Card -->
                    <div class="absolute bottom-5 left-5 right-5 p-4 rounded-2xl bg-white/95 backdrop-blur-xl shadow-2xl border border-white/80">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span class="text-xs font-black text-forest-950 tracking-wide font-display">Menu Teridentifikasi</span>
                            </div>
                            <span class="text-[10px] font-extrabold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-900 border border-emerald-300">Confidence 96%</span>
                        </div>
                        <div class="grid grid-cols-4 gap-2 text-center">
                            <div class="p-2.5 rounded-xl bg-cream-200/90 border border-cream-300/80">
                                <span class="block text-[9px] text-charcoal-muted font-bold uppercase">Kalori</span>
                                <span class="text-sm font-black text-forest-950 font-display">485</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-cream-200/90 border border-cream-300/80">
                                <span class="block text-[9px] text-charcoal-muted font-bold uppercase">Protein</span>
                                <span class="text-sm font-black text-blue-700 font-display">32g</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-cream-200/90 border border-cream-300/80">
                                <span class="block text-[9px] text-charcoal-muted font-bold uppercase">Karbo</span>
                                <span class="text-sm font-black text-amber-700 font-display">58g</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-cream-200/90 border border-cream-300/80">
                                <span class="block text-[9px] text-charcoal-muted font-bold uppercase">Lemak</span>
                                <span class="text-sm font-black text-rose-700 font-display">12g</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Floating Accent: Salad icon pill -->
                <div class="absolute -top-5 -right-5 w-24 h-24 rounded-3xl overflow-hidden border-4 border-white shadow-xl animate-float hidden sm:block">
                    <img src="{{ asset('images/foods/salad.jpg') }}" alt="Salad segar" class="w-full h-full object-cover">
                </div>

                <!-- Floating Badge: Saved status -->
                <div class="absolute -bottom-6 -left-6 px-4 py-3 rounded-2xl bg-white/95 backdrop-blur-md shadow-xl border border-cream-300 flex items-center gap-3 animate-float" style="animation-delay: 1.5s">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center">
                        <i data-lucide="check-check" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="text-xs font-black text-forest-950">Nutrisi Tercatat</p>
                        <p class="text-[10px] text-charcoal-muted">Masuk ke Food Diary</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════ LOGOS / TRUST BAR ══════════════ -->
<section class="py-8 border-y border-cream-400/60 bg-white/50 backdrop-blur-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-center gap-x-12 gap-y-4 text-xs font-extrabold text-charcoal-muted uppercase tracking-wider font-display">
            <div class="flex items-center gap-2.5"><i data-lucide="shield-check" class="w-4 h-4 text-emerald-700"></i> Standar Gizi TKPI Kemenkes</div>
            <div class="flex items-center gap-2.5"><i data-lucide="scan-eye" class="w-4 h-4 text-emerald-700"></i> Vision AI 9Router</div>
            <div class="flex items-center gap-2.5"><i data-lucide="book-marked" class="w-4 h-4 text-emerald-700"></i> Food Diary Medis</div>
            <div class="flex items-center gap-2.5"><i data-lucide="sparkles" class="w-4 h-4 text-champagne-500"></i> Asisten Gizi AI Terpadu</div>
        </div>
    </div>
</section>

<!-- ══════════════ HOW IT WORKS ══════════════ -->
<section id="cara-kerja" class="py-24 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-xs font-black uppercase tracking-widest text-emerald-800 mb-2 block font-display">Alur Presisi & Intuitif</span>
            <p class="text-3xl sm:text-4xl font-black text-forest-950 text-balance font-display">Cara Kerja NutriScan AI</p>
            <p class="text-sm text-charcoal-muted mt-3">Empat langkah cerdas dan alami untuk mengenali piring makanan sehat Anda setiap hari.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
                $steps = [
                    ['icon' => 'camera', 'img' => 'nasi-goreng.jpg', 'title' => 'Foto Sepiring Makanan', 'desc' => 'Ambil foto langsung melalui kamera ponsel atau unggah berkas piring makan Anda.'],
                    ['icon' => 'scan-search', 'img' => 'ayam-bakar.jpg', 'title' => 'Deteksi AI Vision', 'desc' => 'Algoritma 9Router AI mengenali hidangan, bumbu, serta estimasi porsi visual.'],
                    ['icon' => 'calculator', 'img' => 'sate-ayam.jpg', 'title' => 'Sinkronisasi Data Medis', 'desc' => 'Dicocokkan dengan standar gizi resmi TKPI Kemenkes per 100 gram secara presisi.'],
                    ['icon' => 'line-chart', 'img' => 'salad.jpg', 'title' => 'Jurnal & Analitik Harian', 'desc' => 'Otomatis tercatat ke Food Diary, menyajikan tren kalori & makro harian Anda.'],
                ];
            @endphp

            @foreach($steps as $i => $step)
                <div class="group luxury-card rounded-3xl overflow-hidden shadow-xs hover:-translate-y-1.5 transition-all duration-300">
                    <div class="relative h-44 overflow-hidden">
                        <img src="{{ asset('images/foods/' . $step['img']) }}" alt="{{ $step['title'] }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-forest-950/85 via-forest-950/20 to-transparent"></div>
                        <span class="absolute top-3.5 left-3.5 w-9 h-9 rounded-xl bg-white/95 text-forest-950 font-black text-xs flex items-center justify-center shadow-md font-display border border-cream-300/80">0{{ $i + 1 }}</span>
                        <div class="absolute bottom-3 right-3 w-8 h-8 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 text-white">
                            <i data-lucide="{{ $step['icon'] }}" class="w-4 h-4"></i>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-base font-extrabold text-forest-950 mb-2 font-display">{{ $step['title'] }}</h3>
                        <p class="text-xs text-charcoal-muted leading-relaxed font-normal">{{ $step['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ══════════════ FOOD GALLERY ══════════════ -->
<section id="galeri" class="py-24 bg-white/60 border-y border-cream-400/60 backdrop-blur-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-xs font-black uppercase tracking-widest text-emerald-800 mb-2 block font-display">Katalog Kuliner Komprehensif</span>
            <p class="text-3xl sm:text-4xl font-black text-forest-950 text-balance font-display">Mengenali Aneka Kuliner Nusantara & Dunia</p>
            <p class="text-sm text-charcoal-muted mt-3">Dari hidangan tradisional rempah Indonesia hingga santapan barat, model AI kami siap mengenali komposisi gizinya.</p>
        </div>

        @php
            $gallery = [
                ['img' => 'nasi-goreng.jpg', 'name' => 'Nasi Goreng', 'cal' => '330 kkal'],
                ['img' => 'ayam-bakar.jpg', 'name' => 'Ayam Bakar', 'cal' => '260 kkal'],
                ['img' => 'sate-ayam.jpg', 'name' => 'Sate Ayam', 'cal' => '385 kkal'],
                ['img' => 'bakso.jpg', 'name' => 'Bakso Sapi', 'cal' => '295 kkal'],
                ['img' => 'soto-ayam.jpg', 'name' => 'Soto Ayam', 'cal' => '210 kkal'],
                ['img' => 'rendang.jpg', 'name' => 'Rendang Daging', 'cal' => '390 kkal'],
                ['img' => 'mie-goreng.jpg', 'name' => 'Mie Goreng', 'cal' => '350 kkal'],
                ['img' => 'salad.jpg', 'name' => 'Salad Segar', 'cal' => '115 kkal'],
                ['img' => 'burger.jpg', 'name' => 'Burger', 'cal' => '420 kkal'],
                ['img' => 'pizza.jpg', 'name' => 'Pizza Slice', 'cal' => '280 kkal'],
                ['img' => 'tempe-tahu.jpg', 'name' => 'Tempe & Tahu', 'cal' => '180 kkal'],
                ['img' => 'telur-dadar.jpg', 'name' => 'Telur Dadar', 'cal' => '155 kkal'],
            ];
        @endphp

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5">
            @foreach($gallery as $item)
                <div class="group relative rounded-3xl overflow-hidden aspect-square shadow-xs hover:shadow-xl transition-all duration-300 border border-cream-400/60">
                    <img src="{{ asset('images/foods/' . $item['img']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-forest-950/90 via-forest-950/20 to-transparent opacity-90 group-hover:opacity-95 transition-opacity"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-4">
                        <p class="text-white font-black text-sm font-display">{{ $item['name'] }}</p>
                        <p class="text-emerald-300 text-[11px] font-bold">{{ $item['cal'] }}</p>
                    </div>
                    <span class="absolute top-3 right-3 text-[10px] font-black px-2.5 py-0.5 rounded-full bg-white/95 text-forest-950 opacity-0 group-hover:opacity-100 transition-opacity shadow-sm border border-cream-300/80">AI Verified</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ══════════════ FEATURES ══════════════ -->
<section id="fitur" class="py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-xs font-black uppercase tracking-widest text-emerald-800 mb-2 block font-display">Teknologi Berkelas Dunia</span>
            <p class="text-3xl sm:text-4xl font-black text-forest-950 text-balance font-display">Semua Kebutuhan Gaya Hidup Sadar Nutrisi</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="luxury-card p-8 rounded-3xl group">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-forest-900 to-emerald-800 text-white flex items-center justify-center mb-6 shadow-lg shadow-forest-950/20 border border-emerald-600/30 group-hover:scale-105 transition-transform">
                    <i data-lucide="scan" class="w-7 h-7 text-emerald-300"></i>
                </div>
                <h3 class="text-lg font-black text-forest-950 mb-2 font-display">AI Computer Vision</h3>
                <p class="text-xs sm:text-sm text-charcoal-muted leading-relaxed font-normal">
                    Identifikasi otomatis berbagai hidangan kompleks berkuah, digoreng, maupun dipanggang dengan kemampuan penyesuaian porsi manual.
                </p>
            </div>

            <div class="luxury-card p-8 rounded-3xl group">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-teal-800 to-emerald-700 text-white flex items-center justify-center mb-6 shadow-lg shadow-teal-950/20 border border-teal-500/30 group-hover:scale-105 transition-transform">
                    <i data-lucide="pie-chart" class="w-7 h-7 text-teal-200"></i>
                </div>
                <h3 class="text-lg font-black text-forest-950 mb-2 font-display">Perhitungan Makro & Kafein</h3>
                <p class="text-xs sm:text-sm text-charcoal-muted leading-relaxed font-normal">
                    Kalori, protein, karbohidrat, lemak, serta asupan kafein dihitung secara presisi dari basis data gizi Kementerian Kesehatan Republik Indonesia.
                </p>
            </div>

            <div class="luxury-card p-8 rounded-3xl group">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-700 to-champagne-600 text-white flex items-center justify-center mb-6 shadow-lg shadow-amber-950/20 border border-amber-400/30 group-hover:scale-105 transition-transform">
                    <i data-lucide="message-square" class="w-7 h-7 text-champagne-200"></i>
                </div>
                <h3 class="text-lg font-black text-forest-950 mb-2 font-display">Asisten Gizi AI 24/7</h3>
                <p class="text-xs sm:text-sm text-charcoal-muted leading-relaxed font-normal">
                    Dapatkan rekomendasi makanan pengganti, panduan defisit/surplus kalori, dan tips kesehatan kontekstual dari chatbot asisten gizi cerdas.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════ INTERACTIVE LIVE SCANNER SIMULATOR ══════════════ -->
<section class="py-24 bg-cream-100/90 border-b border-cream-400/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full luxury-pill text-forest-950 text-xs font-bold uppercase tracking-wider mb-2 shadow-xs font-display">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                <span>Simulasi Interaktif Vision AI</span>
            </span>
            <h2 class="text-3xl sm:text-4xl font-black text-forest-950 text-balance font-display">Uji Coba Deteksi Piring Secara Langsung</h2>
            <p class="text-sm text-charcoal-muted mt-2">Pilih salah satu menu di bawah untuk menyaksikan bagaimana Vision AI mengekstrak data nutrisi seketika.</p>
        </div>

        <div class="max-w-4xl mx-auto luxury-card rounded-3xl p-6 sm:p-8 border border-cream-400/90 shadow-xl">
            <!-- Plate selector pills -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
                <button type="button" onclick="simulatePlateScan('nasi-goreng')" id="plateBtn-nasi-goreng"
                    class="plate-choice-btn p-3 rounded-2xl border-2 border-emerald-800 bg-emerald-50/80 text-forest-950 font-bold text-xs flex items-center gap-2.5 transition">
                    <img src="{{ asset('images/foods/nasi-goreng.jpg') }}" alt="Nasi Goreng" class="w-8 h-8 rounded-xl object-cover">
                    <span>Nasi Goreng</span>
                </button>
                <button type="button" onclick="simulatePlateScan('ayam-bakar')" id="plateBtn-ayam-bakar"
                    class="plate-choice-btn p-3 rounded-2xl border-2 border-cream-300 bg-white text-charcoal font-bold text-xs flex items-center gap-2.5 hover:border-emerald-600 transition">
                    <img src="{{ asset('images/foods/ayam-bakar.jpg') }}" alt="Ayam Bakar" class="w-8 h-8 rounded-xl object-cover">
                    <span>Ayam Bakar</span>
                </button>
                <button type="button" onclick="simulatePlateScan('sate-ayam')" id="plateBtn-sate-ayam"
                    class="plate-choice-btn p-3 rounded-2xl border-2 border-cream-300 bg-white text-charcoal font-bold text-xs flex items-center gap-2.5 hover:border-emerald-600 transition">
                    <img src="{{ asset('images/foods/sate-ayam.jpg') }}" alt="Sate Ayam" class="w-8 h-8 rounded-xl object-cover">
                    <span>Sate Ayam</span>
                </button>
                <button type="button" onclick="simulatePlateScan('salad')" id="plateBtn-salad"
                    class="plate-choice-btn p-3 rounded-2xl border-2 border-cream-300 bg-white text-charcoal font-bold text-xs flex items-center gap-2.5 hover:border-emerald-600 transition">
                    <img src="{{ asset('images/foods/salad.jpg') }}" alt="Salad" class="w-8 h-8 rounded-xl object-cover">
                    <span>Salad Segar</span>
                </button>
            </div>

            <!-- Viewfinder with Laser & Live Result -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                <!-- Laser Viewfinder (6 cols) -->
                <div class="md:col-span-6 relative rounded-2xl overflow-hidden aspect-[4/3] bg-stone-950 border-2 border-emerald-600/60 shadow-inner group">
                    <img id="simPhoto" src="{{ asset('images/foods/nasi-goreng.jpg') }}" alt="Food plate" class="w-full h-full object-cover">
                    
                    <!-- Laser Scanner Line -->
                    <div class="absolute inset-x-0 h-0.5 bg-gradient-to-r from-transparent via-emerald-400 to-transparent shadow-[0_0_14px_#34d399] animate-laser pointer-events-none"></div>

                    <!-- HUD Badges -->
                    <div class="absolute top-3 left-3 px-3 py-1 rounded-full bg-black/70 backdrop-blur-md text-[10px] text-emerald-300 font-bold border border-emerald-500/40">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping inline-block mr-1"></span>
                        <span id="simConfidence">Vision Match: 98%</span>
                    </div>

                    <div class="absolute bottom-3 right-3 px-2.5 py-1 rounded-lg bg-black/70 backdrop-blur-md text-[10px] font-mono text-white/90 border border-white/10">
                        Porsi Visual: <strong class="text-emerald-300" id="simPortion">200g</strong>
                    </div>
                </div>

                <!-- Live Nutrition Output (6 cols) -->
                <div class="md:col-span-6 space-y-4">
                    <div>
                        <span class="text-[10px] font-black uppercase text-emerald-800 tracking-wider font-display">Hasil Ekstraksi Nutrisi</span>
                        <h3 class="text-2xl font-black text-forest-950 font-display" id="simFoodTitle">Nasi Goreng Telur Spesial</h3>
                        <p class="text-xs text-charcoal-muted mt-1 leading-relaxed" id="simIngredients">Bahan terdeteksi: Beras putih, telur ayam, bawang merah, kecap manis, minyak nabati.</p>
                    </div>

                    <!-- Macro Grid -->
                    <div class="grid grid-cols-4 gap-2 text-center pt-2">
                        <div class="p-3 rounded-2xl bg-cream-200/90 border border-cream-300/80">
                            <span class="text-[10px] font-bold text-forest-950 uppercase block">Kalori</span>
                            <span class="text-lg font-black text-forest-950 font-display" id="simCals">330</span>
                            <span class="text-[9px] text-charcoal-muted block">kkal</span>
                        </div>
                        <div class="p-3 rounded-2xl bg-blue-50/80 border border-blue-200">
                            <span class="text-[10px] font-bold text-blue-800 uppercase block">Protein</span>
                            <span class="text-lg font-black text-blue-950 font-display" id="simProt">9.8g</span>
                            <span class="text-[9px] text-charcoal-muted block">gram</span>
                        </div>
                        <div class="p-3 rounded-2xl bg-amber-50/80 border border-amber-200">
                            <span class="text-[10px] font-bold text-amber-800 uppercase block">Karbo</span>
                            <span class="text-lg font-black text-amber-950 font-display" id="simCarbs">42g</span>
                            <span class="text-[9px] text-charcoal-muted block">gram</span>
                        </div>
                        <div class="p-3 rounded-2xl bg-rose-50/80 border border-rose-200">
                            <span class="text-[10px] font-bold text-rose-800 uppercase block">Lemak</span>
                            <span class="text-lg font-black text-rose-950 font-display" id="simFat">14g</span>
                            <span class="text-[9px] text-charcoal-muted block">gram</span>
                        </div>
                    </div>

                    <div class="pt-2">
                        <a href="{{ route('register') }}" class="w-full flex items-center justify-center gap-2 py-3.5 rounded-2xl bg-gradient-to-r from-forest-900 to-emerald-900 hover:from-forest-950 hover:to-emerald-950 text-white font-bold text-xs shadow-md shadow-forest-950/20 border border-emerald-700/50 transition">
                            <i data-lucide="camera" class="w-4 h-4 text-emerald-300"></i>
                            <span>Coba Foto Piring Anda Sendiri (Gratis)</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════ INTERACTIVE BMR & CALORIE CALCULATOR ══════════════ -->
<section class="py-24 bg-white/70 backdrop-blur-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full luxury-pill text-forest-950 text-xs font-bold uppercase tracking-wider mb-2 font-display">
                <i data-lucide="calculator" class="w-3.5 h-3.5 text-emerald-700"></i>
                <span>Kalkulator Diet Sains Medis</span>
            </span>
            <h2 class="text-3xl sm:text-4xl font-black text-forest-950 text-balance font-display">Hitung Kebutuhan Kalori Harian Anda</h2>
            <p class="text-sm text-charcoal-muted mt-2">Formula Mifflin-St Jeor menghitung angka metabolisme dasar (BMR) dan target makronutrien optimal Anda secara instan.</p>
        </div>

        <div class="max-w-4xl mx-auto luxury-card rounded-3xl p-6 sm:p-8 border border-cream-400/90 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            
            <!-- Left: Inputs (7 cols) -->
            <div class="lg:col-span-7 space-y-4">
                <!-- Gender Toggle -->
                <div>
                    <label class="block text-xs font-extrabold text-forest-950 uppercase tracking-wider mb-2 font-display">Jenis Kelamin</label>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" onclick="setCalcGender('male')" id="genderMaleBtn"
                            class="py-2.5 px-4 rounded-xl border-2 border-emerald-800 bg-emerald-50/80 text-forest-950 font-bold text-xs flex items-center justify-center gap-2 transition">
                            <span>👨 Pria</span>
                        </button>
                        <button type="button" onclick="setCalcGender('female')" id="genderFemaleBtn"
                            class="py-2.5 px-4 rounded-xl border-2 border-cream-300 bg-white text-charcoal-muted font-bold text-xs flex items-center justify-center gap-2 transition">
                            <span>👩 Wanita</span>
                        </button>
                    </div>
                </div>

                <!-- Numeric Inputs -->
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-forest-950 uppercase tracking-wider mb-1 font-display">Usia (Tahun)</label>
                        <input type="number" id="calcAge" value="22" min="12" max="100" oninput="calculateBmrAndTdee()"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-cream-300 text-sm font-bold text-charcoal bg-white focus:outline-none focus:ring-2 focus:ring-emerald-700">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-forest-950 uppercase tracking-wider mb-1 font-display">Berat (kg)</label>
                        <input type="number" id="calcWeight" value="65" min="30" max="250" oninput="calculateBmrAndTdee()"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-cream-300 text-sm font-bold text-charcoal bg-white focus:outline-none focus:ring-2 focus:ring-emerald-700">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-forest-950 uppercase tracking-wider mb-1 font-display">Tinggi (cm)</label>
                        <input type="number" id="calcHeight" value="170" min="100" max="250" oninput="calculateBmrAndTdee()"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-cream-300 text-sm font-bold text-charcoal bg-white focus:outline-none focus:ring-2 focus:ring-emerald-700">
                    </div>
                </div>

                <!-- Activity Level -->
                <div>
                    <label class="block text-xs font-bold text-forest-950 uppercase tracking-wider mb-1 font-display">Tingkat Aktivitas Harian</label>
                    <select id="calcActivity" onchange="calculateBmrAndTdee()"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-cream-300 text-xs font-semibold text-charcoal bg-white focus:outline-none focus:ring-2 focus:ring-emerald-700">
                        <option value="1.2">Jarang bergerak (Duduk di depan meja, tanpa olahraga rutin)</option>
                        <option value="1.375" selected>Ringan (Olahraga ringan 1-3 hari per minggu)</option>
                        <option value="1.55">Sedang (Olahraga aktif 3-5 hari per minggu)</option>
                        <option value="1.725">Sangat Aktif (Latihan intensif 6-7 hari per minggu)</option>
                    </select>
                </div>
            </div>

            <!-- Right: Results Card (5 cols) -->
            <div class="lg:col-span-5 bg-gradient-to-br from-forest-950 via-forest-900 to-emerald-950 text-white p-6 rounded-3xl shadow-xl space-y-4 border border-emerald-600/30">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-300 block font-display">Total Kebutuhan Harian (TDEE)</span>
                    <div class="flex items-baseline gap-2 mt-1">
                        <span class="text-4xl font-black text-white font-display" id="outTdee">2.145</span>
                        <span class="text-sm font-bold text-emerald-200">kkal / hari</span>
                    </div>
                    <p class="text-[11px] text-emerald-200/70 mt-1">BMR (Metabolisme Dasar): <strong id="outBmr" class="text-white">1.560</strong> kkal</p>
                </div>

                <!-- Balanced Macros Recommendation -->
                <div class="pt-3 border-t border-emerald-800/80 space-y-2">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-300 block font-display">Komposisi Makronutrien Ideal:</span>
                    <div class="grid grid-cols-3 gap-2 text-center text-xs">
                        <div class="p-2 rounded-xl bg-blue-900/50 border border-blue-400/30">
                            <span class="text-[9px] text-blue-200 font-bold block">Protein (25%)</span>
                            <span class="font-black text-white text-sm font-display" id="outProt">134g</span>
                        </div>
                        <div class="p-2 rounded-xl bg-amber-900/50 border border-amber-400/30">
                            <span class="text-[9px] text-amber-200 font-bold block">Karbo (50%)</span>
                            <span class="font-black text-white text-sm font-display" id="outCarbs">268g</span>
                        </div>
                        <div class="p-2 rounded-xl bg-rose-900/50 border border-rose-400/30">
                            <span class="text-[9px] text-rose-200 font-bold block">Lemak (25%)</span>
                            <span class="font-black text-white text-sm font-display" id="outFat">60g</span>
                        </div>
                    </div>
                </div>

                <div class="pt-1">
                    <a href="{{ route('register') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-white text-forest-950 font-black text-xs hover:bg-cream-100 transition shadow-sm font-display">
                        <span>Terapkan Target Ini di NutriScan</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-emerald-700"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════ TECHNOLOGY ══════════════ -->
<section id="teknologi" class="py-24 bg-gradient-to-b from-forest-900 to-forest-950 text-white relative overflow-hidden border-t border-forest-850">
    <div class="absolute -top-32 -right-32 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="text-xs font-black uppercase tracking-widest text-emerald-400 mb-2 block font-display">Arsitektur Cerdas & Medis</span>
                <p class="text-3xl sm:text-4xl font-black mb-4 text-balance font-display">Vision AI Terintegrasi Data Resmi Kemenkes</p>
                <p class="text-emerald-100/70 text-sm leading-relaxed mb-8 max-w-lg font-normal">
                    NutriScan AI memadukan keunggulan computer vision modern dengan Tabel Komposisi Pangan Indonesia (TKPI) dari Kementerian Kesehatan untuk menghasilkan data nutrisi yang dapat dipertanggungjawabkan secara klinis.
                </p>

                <div class="space-y-4">
                    <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/5 border border-emerald-500/20 backdrop-blur-sm">
                        <div class="w-10 h-10 rounded-xl bg-emerald-800/80 flex items-center justify-center flex-shrink-0 text-emerald-300 border border-emerald-600/30"><i data-lucide="eye" class="w-5 h-5"></i></div>
                        <div><h4 class="font-black text-sm font-display">9Router Multi-Angle Vision AI</h4><p class="text-xs text-emerald-100/60 mt-0.5">Analisis gambar beresolusi tinggi dengan deteksi tekstur, saus, dan estimasi berat porsi.</p></div>
                    </div>
                    <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/5 border border-emerald-500/20 backdrop-blur-sm">
                        <div class="w-10 h-10 rounded-xl bg-emerald-800/80 flex items-center justify-center flex-shrink-0 text-emerald-300 border border-emerald-600/30"><i data-lucide="database" class="w-5 h-5"></i></div>
                        <div><h4 class="font-black text-sm font-display">Master Database Gizi TKPI</h4><p class="text-xs text-emerald-100/60 mt-0.5">Nilai makronutrien, serat, mikronutrien, dan kafein berbasis takaran riil standar laboratorium.</p></div>
                    </div>
                    <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/5 border border-emerald-500/20 backdrop-blur-sm">
                        <div class="w-10 h-10 rounded-xl bg-emerald-800/80 flex items-center justify-center flex-shrink-0 text-champagne-300 border border-champagne-500/30"><i data-lucide="sparkles" class="w-5 h-5"></i></div>
                        <div><h4 class="font-black text-sm font-display">Konsultasi Interaktif AI Assistant</h4><p class="text-xs text-emerald-100/60 mt-0.5">Dapatkan anjuran gizi dan pola makan dalam Bahasa Indonesia yang ramah dan kontekstual.</p></div>
                    </div>
                </div>
            </div>

            <!-- Photo Mock -->
            <div class="relative">
                <div class="rounded-[2.5rem] overflow-hidden border-4 border-emerald-700/40 shadow-2xl shadow-forest-950/60">
                    <img src="{{ asset('images/hero/hero-scan.jpg') }}" alt="Proses memindai makanan" class="w-full h-88 object-cover">
                </div>
                <div class="absolute -bottom-6 -left-6 px-6 py-4 rounded-2xl bg-white/95 backdrop-blur-md text-charcoal shadow-2xl flex items-center gap-3.5 border border-cream-300">
                    <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center"><i data-lucide="zap" class="w-6 h-6"></i></div>
                    <div><p class="text-sm font-black text-forest-950 font-display">Hasil Instan</p><p class="text-[11px] text-charcoal-muted">Komputasi nutrisi dalam hitungan detik</p></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════ CTA ══════════════ -->
<section class="py-24">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-[3rem] overflow-hidden shadow-2xl border border-emerald-700/40">
            <img src="{{ asset('images/hero/hero-food.jpg') }}" alt="Makanan sehat" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-forest-950/95 via-forest-900/90 to-emerald-950/80"></div>
            <div class="relative z-10 px-8 sm:px-14 py-20 text-center text-white space-y-6">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-800/60 text-emerald-200 text-xs font-bold border border-emerald-500/40 font-display">
                    Mulai Perjalanan Hidup Sehat Hari Ini
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-balance font-display">Siap Memulai Pola Makan Sadar Gizi?</h2>
                <p class="text-emerald-100/80 text-sm sm:text-base max-w-xl mx-auto leading-relaxed">
                    Bergabunglah secara gratis hari ini. Foto makanan Anda, pahami nutrisinya, dan capai kebugaran tubuh optimal bersama NutriScan AI.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-2">
                    <a href="{{ route('register') }}" class="w-full sm:w-auto px-9 py-4 rounded-2xl bg-white text-forest-950 font-black hover:bg-cream-100 hover:scale-105 transition-all shadow-xl font-display">
                        Buat Akun Sekarang — Gratis
                    </a>
                    <a href="{{ route('login') }}" class="w-full sm:w-auto px-8 py-4 rounded-2xl border border-emerald-400/60 text-white font-bold hover:bg-white/10 transition-colors font-display">
                        Masuk ke Akun
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════ LANDING INTERACTION LOGIC ══════════════ -->
<script>
/* ══════════════ 1. Interactive Plate Scanner Simulator ══════════════ */
const SIMULATED_PLATES = {
    'nasi-goreng': {
        img: '{{ asset("images/foods/nasi-goreng.jpg") }}',
        title: 'Nasi Goreng Telur Spesial',
        confidence: '98%',
        portion: '200g',
        ingredients: 'Bahan terdeteksi: Beras putih, telur ayam, bawang merah, kecap manis, minyak nabati.',
        cals: '330',
        prot: '9.8g',
        carbs: '42g',
        fat: '14g'
    },
    'ayam-bakar': {
        img: '{{ asset("images/foods/ayam-bakar.jpg") }}',
        title: 'Ayam Bakar Bumbu Madu',
        confidence: '96%',
        portion: '150g',
        ingredients: 'Bahan terdeteksi: Daging ayam paha/dada, bumbu rempah kuning, kecap manis, lalapan.',
        cals: '260',
        prot: '28g',
        carbs: '6.5g',
        fat: '13.5g'
    },
    'sate-ayam': {
        img: '{{ asset("images/foods/sate-ayam.jpg") }}',
        title: 'Sate Ayam Bumbu Kacang',
        confidence: '95%',
        portion: '10 tusuk (180g)',
        ingredients: 'Bahan terdeteksi: Daging ayam fillet, saus kacang tanah gurih, bawang merah iris, lontong.',
        cals: '385',
        prot: '24g',
        carbs: '22g',
        fat: '21g'
    },
    'salad': {
        img: '{{ asset("images/foods/salad.jpg") }}',
        title: 'Salad Sayur Segar Saus Wijen',
        confidence: '97%',
        portion: '180g',
        ingredients: 'Bahan terdeteksi: Selada romaine, tomat ceri, mentimun jepang, wortel serut, biji wijen.',
        cals: '115',
        prot: '3.2g',
        carbs: '9.5g',
        fat: '7.0g'
    }
};

function simulatePlateScan(key) {
    const data = SIMULATED_PLATES[key];
    if (!data) return;

    // Highlight button
    document.querySelectorAll('.plate-choice-btn').forEach(b => {
        b.classList.remove('border-emerald-700', 'bg-emerald-50', 'text-emerald-950');
        b.classList.add('border-stone-200', 'bg-white', 'text-charcoal');
    });

    const activeBtn = document.getElementById('plateBtn-' + key);
    if (activeBtn) {
        activeBtn.classList.remove('border-stone-200', 'bg-white', 'text-charcoal');
        activeBtn.classList.add('border-emerald-700', 'bg-emerald-50', 'text-emerald-950');
    }

    // Animate image
    const photo = document.getElementById('simPhoto');
    photo.classList.add('opacity-40');
    setTimeout(() => {
        photo.src = data.img;
        document.getElementById('simConfidence').textContent = 'Vision Match: ' + data.confidence;
        document.getElementById('simPortion').textContent = data.portion;
        document.getElementById('simFoodTitle').textContent = data.title;
        document.getElementById('simIngredients').textContent = data.ingredients;
        document.getElementById('simCals').textContent = data.cals;
        document.getElementById('simProt').textContent = data.prot;
        document.getElementById('simCarbs').textContent = data.carbs;
        document.getElementById('simFat').textContent = data.fat;
        photo.classList.remove('opacity-40');
    }, 150);
}

/* ══════════════ 2. Interactive BMR & Calorie Calculator ══════════════ */
let calcGender = 'male';

function setCalcGender(gender) {
    calcGender = gender;
    const maleBtn = document.getElementById('genderMaleBtn');
    const femaleBtn = document.getElementById('genderFemaleBtn');

    if (gender === 'male') {
        maleBtn.className = 'py-2.5 px-4 rounded-xl border-2 border-emerald-700 bg-emerald-50 text-emerald-900 font-bold text-xs flex items-center justify-center gap-2 transition';
        femaleBtn.className = 'py-2.5 px-4 rounded-xl border-2 border-stone-300 bg-white text-charcoal-muted font-bold text-xs flex items-center justify-center gap-2 transition';
    } else {
        femaleBtn.className = 'py-2.5 px-4 rounded-xl border-2 border-emerald-700 bg-emerald-50 text-emerald-900 font-bold text-xs flex items-center justify-center gap-2 transition';
        maleBtn.className = 'py-2.5 px-4 rounded-xl border-2 border-stone-300 bg-white text-charcoal-muted font-bold text-xs flex items-center justify-center gap-2 transition';
    }
    calculateBmrAndTdee();
}

function calculateBmrAndTdee() {
    const age = parseFloat(document.getElementById('calcAge').value) || 25;
    const weight = parseFloat(document.getElementById('calcWeight').value) || 60;
    const height = parseFloat(document.getElementById('calcHeight').value) || 165;
    const activity = parseFloat(document.getElementById('calcActivity').value) || 1.375;

    // Mifflin-St Jeor Formula
    let bmr = (10 * weight) + (6.25 * height) - (5 * age);
    bmr = calcGender === 'male' ? bmr + 5 : bmr - 161;

    const tdee = Math.round(bmr * activity);

    // Macros: 25% protein (4 kcal/g), 50% carbs (4 kcal/g), 25% fat (9 kcal/g)
    const protGrams = Math.round((tdee * 0.25) / 4);
    const carbsGrams = Math.round((tdee * 0.50) / 4);
    const fatGrams = Math.round((tdee * 0.25) / 9);

    document.getElementById('outBmr').textContent = Math.round(bmr).toLocaleString('id-ID');
    document.getElementById('outTdee').textContent = tdee.toLocaleString('id-ID');
    document.getElementById('outProt').textContent = protGrams + 'g';
    document.getElementById('outCarbs').textContent = carbsGrams + 'g';
    document.getElementById('outFat').textContent = fatGrams + 'g';
}

document.addEventListener('DOMContentLoaded', () => {
    calculateBmrAndTdee();
});
</script>
@endsection
