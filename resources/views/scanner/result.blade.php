@extends('layouts.app')

@section('title', 'Hasil Analisis Nutrisi — NutriScan AI')
@section('page_title', 'Hasil Analisis AI')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <!-- Header Action Navigation -->
    <div class="flex items-center justify-between">
        <a href="{{ route('scanner.index') }}" class="inline-flex items-center gap-2 text-xs font-extrabold text-forest-950 hover:text-emerald-800 bg-white/80 hover:bg-white px-4 py-2.5 rounded-2xl border border-cream-300 shadow-xs transition-all font-display">
            <i data-lucide="arrow-left" class="w-4 h-4 text-emerald-700"></i>
            <span>Scan Makanan Lain</span>
        </a>
        <div class="flex items-center gap-2">
            <button type="button" onclick="copyNutritionSummary()" class="inline-flex items-center gap-1.5 text-xs font-bold text-forest-950 bg-white/80 hover:bg-white px-3.5 py-2 rounded-2xl border border-cream-300 shadow-xs transition-all font-display" title="Salin ringkasan nutrisi ke clipboard">
                <i data-lucide="copy" class="w-3.5 h-3.5 text-emerald-700"></i>
                <span>Salin Rincian</span>
            </button>
            <span class="text-xs font-mono font-bold px-3 py-1.5 rounded-xl bg-cream-100 border border-cream-300 text-charcoal-muted">
                #SCN-{{ str_pad($scan->id, 5, '0', STR_PAD_LEFT) }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

        <!-- Left Column: Photo & AI Intelligence Tagging (5 cols) -->
        <div class="lg:col-span-5 space-y-5">
            <div class="aesthetic-card p-6 sm:p-7 rounded-[2.5rem] space-y-5">
                
                <!-- Food Photo with Modern Overlay -->
                <div class="rounded-3xl overflow-hidden bg-forest-950 border border-cream-300 aspect-square flex items-center justify-center relative shadow-inner group">
                    <img src="{{ $scan->image_url }}" alt="{{ $scan->identified_food_name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    
                    <div class="absolute top-3.5 left-3.5 px-3 py-1.5 rounded-full bg-forest-950/75 backdrop-blur-md text-[11px] text-white font-bold flex items-center gap-1.5 border border-white/15 shadow-lg font-display">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5 text-champagne-300 animate-pulse"></i>
                        <span>Vision AI Verified</span>
                    </div>

                    @if($scan->confidence)
                        <div class="absolute bottom-3.5 right-3.5 px-3 py-1.5 rounded-full bg-forest-950/80 backdrop-blur-md text-[11px] text-emerald-300 font-bold border border-emerald-500/30 shadow-lg font-display">
                            Confidence: {{ round($scan->confidence * 100) }}%
                        </div>
                    @endif
                </div>

                <!-- AI Identification Header -->
                <div class="pt-1">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-black uppercase tracking-wider text-emerald-900 bg-emerald-100/90 px-2.5 py-0.5 rounded-md border border-emerald-300 font-display">
                            Hasil Vision AI
                        </span>
                        <span class="text-xs text-charcoal-light font-display">{{ $scan->created_at->diffForHumans() }}</span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl font-black text-forest-950 tracking-tight font-display">{{ $scan->identified_food_name }}</h2>

                     @if(!empty($scan->ai_response['notes']))
                         <p class="text-xs text-charcoal-muted mt-3 p-4 rounded-2xl bg-cream-100/90 border border-cream-300/80 leading-relaxed font-normal">
                             {{ $scan->ai_response['notes'] }}
                         </p>
                     @endif
                     @if(!empty($scan->ai_response['portion_min_grams']) || !empty($scan->ai_response['portion_max_grams']) || !empty($scan->ai_response['portion_method']))
                         <div class="mt-3 p-4 rounded-2xl bg-emerald-50/80 border border-emerald-200 text-xs text-emerald-950">
                             <strong class="block">Validasi estimasi porsi</strong>
                             <span class="block mt-1">Rentang visual: {{ round($scan->ai_response['portion_min_grams'] ?? $portionGrams) }}–{{ round($scan->ai_response['portion_max_grams'] ?? $portionGrams) }} gram</span>
                             @if(!empty($scan->ai_response['portion_method']))<span class="block mt-1 text-emerald-800">Dasar: {{ $scan->ai_response['portion_method'] }}</span>@endif
                         </div>
                     @endif
                     @if(!$selectedFood && !empty($scan->ai_response['nutrition_basis']))
                         <div class="mt-3 p-4 rounded-2xl bg-blue-50/80 border border-blue-200 text-xs text-blue-950">
                             <strong class="block">Dasar kalkulasi nutrisi AI</strong>
                             <span class="block mt-1">{{ $scan->ai_response['nutrition_basis'] }}</span>
                             @if(isset($scan->ai_response['nutrition_confidence']))
                                 <span class="block mt-1 text-blue-800">Keyakinan kalkulasi: {{ round($scan->ai_response['nutrition_confidence'] * 100) }}%</span>
                             @endif
                         </div>
                      @endif

                      <!-- Detected Ingredients Chips -->
                    @if(!empty($scan->ai_response['possible_ingredients']) && is_array($scan->ai_response['possible_ingredients']))
                        <div class="mt-4 pt-3.5 border-t border-cream-300/80">
                            <span class="text-[10px] font-extrabold text-charcoal-light uppercase tracking-wider block mb-2.5 font-display">Komponen Teridentifikasi:</span>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($scan->ai_response['possible_ingredients'] as $ing)
                                    <span class="inline-flex items-center gap-1 text-[11px] px-3 py-1 rounded-full bg-cream-200/90 text-forest-950 font-semibold border border-cream-300">
                                        <i data-lucide="check" class="w-3 h-3 text-emerald-700"></i>
                                        <span>{{ $ing }}</span>
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Database Matching Status -->
                <div class="pt-3.5 border-t border-cream-300/80 text-xs">
                    @if($selectedFood)
                        <div class="flex items-center gap-2.5 text-forest-950 font-semibold bg-emerald-50/80 p-3 rounded-2xl border border-emerald-200">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-700 flex-shrink-0"></i>
                            <span class="truncate">Tercocokkan ke database: <strong>{{ $selectedFood->name }}</strong></span>
                        </div>
                        <p class="text-[11px] text-charcoal-light mt-1.5 pl-1 font-display">Sumber: {{ $selectedFood->nutrition_source ?: 'Tabel Komposisi Pangan Indonesia (TKPI Kemenkes)' }}</p>
                    @else
                        <div class="flex items-center gap-2.5 text-amber-950 font-semibold bg-amber-50 p-3 rounded-2xl border border-amber-200">
                            <i data-lucide="info" class="w-4 h-4 text-amber-600 flex-shrink-0"></i>
                            <span>Belum ada padanan basis data. Nilai yang tersedia berasal dari estimasi AI dan perlu dikonfirmasi pada label kemasan.</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Medical Disclaimer Card -->
            <div class="p-4 rounded-2xl bg-cream-100/90 border border-cream-300/80 text-xs text-charcoal-muted flex items-start gap-3">
                <i data-lucide="shield-check" class="w-5 h-5 text-emerald-700 flex-shrink-0 mt-0.5"></i>
                <div class="space-y-1">
                    <strong class="text-forest-950 block font-display">Akurasi & Standar Medis:</strong>
                    <p class="text-[11px] leading-relaxed">
                        Nilai nutrisi diestimasi dari analisis visual piring dan data acuan komposisi pangan resmi (TKPI/USDA).
                    </p>
                </div>
            </div>
        </div>

        <!-- Right Column: Portion Adjustment, Nutrition Chart, & Save to Diary (7 cols) -->
        <div class="lg:col-span-7 space-y-6">

            <div class="aesthetic-card p-7 sm:p-8 rounded-[2.5rem] space-y-6">

                <form method="POST" action="{{ route('scanner.save', $scan->id) }}" id="saveDiaryForm">
                    @csrf

                    <!-- 1. Koreksi / Pilihan Makanan Database -->
                    <div class="space-y-2.5 pb-6 border-b border-cream-300/80">
                        <div class="flex items-center justify-between">
                            <label for="food_id" class="block text-xs font-black uppercase tracking-wider text-forest-950 font-display">
                                Padanan Menu di Basis Data
                            </label>
                            <span class="text-[11px] text-emerald-800 font-bold font-display">Dapat disesuaikan</span>
                        </div>
                        <select id="food_id" name="food_id" onchange="onFoodSelectionChanged(this)"
                            class="w-full px-4 py-3 rounded-2xl border border-cream-300 bg-white text-sm font-semibold text-charcoal focus:outline-none focus:ring-2 focus:ring-emerald-700 transition">
                            <option value="">-- Gunakan Hasil Taksiran AI ({{ $scan->identified_food_name }}) --</option>
                            @foreach($allFoods as $f)
                                <option value="{{ $f->id }}"
                                    data-cals="{{ $f->calories_per_100g }}"
                                    data-prot="{{ $f->protein_per_100g }}"
                                    data-carbs="{{ $f->carbohydrates_per_100g }}"
                                    data-fat="{{ $f->fat_per_100g }}"
                                    data-fiber="{{ $f->fiber_per_100g ?? 0 }}"
                                    data-caffeine="{{ $f->caffeine_mg ?? 0 }}"
                                    data-source="{{ $f->nutrition_source }}"
                                    {{ ($selectedFood && $selectedFood->id === $f->id) || (!$selectedFood && stripos($f->name, $scan->identified_food_name) !== false) ? 'selected' : '' }}>
                                    {{ $f->name }} ({{ $f->category }}) — {{ $f->calories_per_100g }} kkal/100g
                                </option>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-charcoal-light">Jika hidangan berbeda, pilih menu yang paling mewakili dari daftar di atas.</p>
                    </div>

                    <!-- 2. Porsi Slider & Input Dinamis -->
                    <div class="space-y-4 py-5 border-b border-cream-300/80">
                        <div class="flex items-center justify-between">
                            <div>
                                <label for="portion_grams" class="text-xs font-black uppercase tracking-wider text-forest-950 block font-display">
                                    Takaran Porsi Hidangan
                                </label>
                                <span class="text-[11px] text-charcoal-muted">Geser atau ketik gramasi aktual yang Anda konsumsi</span>
                            </div>
                            <div class="flex items-center gap-1.5 bg-white px-3.5 py-1.5 rounded-xl border border-cream-300 shadow-xs">
                                <input type="number" id="portionInput" min="10" max="2000" step="5" value="{{ $portionGrams }}"
                                    oninput="syncPortionSlider(this.value)"
                                    class="w-16 text-center font-black text-sm bg-transparent text-forest-950 focus:outline-none font-display">
                                <span class="text-xs font-bold text-emerald-800">gram</span>
                            </div>
                        </div>

                        <!-- Slider Bar -->
                        <div class="pt-1">
                            <input type="range" id="portionSlider" min="20" max="800" step="5" value="{{ $portionGrams }}"
                                oninput="syncPortionInput(this.value)"
                                class="w-full accent-emerald-800 cursor-pointer h-2 bg-cream-300 rounded-lg">
                        </div>

                        <!-- Preset Portions Buttons -->
                        <div class="flex flex-wrap gap-2 pt-1 font-display">
                            <button type="button" onclick="setPortion(100)" class="text-xs px-3.5 py-1.5 rounded-xl bg-white hover:bg-emerald-100 hover:text-emerald-950 border border-cream-300 transition font-bold shadow-xs">100g (Porsi Kecil)</button>
                            <button type="button" onclick="setPortion(180)" class="text-xs px-3.5 py-1.5 rounded-xl bg-white hover:bg-emerald-100 hover:text-emerald-950 border border-cream-300 transition font-bold shadow-xs">180g (Sedang)</button>
                            <button type="button" onclick="setPortion(250)" class="text-xs px-3.5 py-1.5 rounded-xl bg-white hover:bg-emerald-100 hover:text-emerald-950 border border-cream-300 transition font-bold shadow-xs">250g (Standar)</button>
                            <button type="button" onclick="setPortion(350)" class="text-xs px-3.5 py-1.5 rounded-xl bg-white hover:bg-emerald-100 hover:text-emerald-950 border border-cream-300 transition font-bold shadow-xs">350g (Kenyang)</button>
                        </div>

                        <!-- Hidden input for form submission -->
                        <input type="hidden" name="portion_grams" id="portion_grams_field" value="{{ $portionGrams }}">
                    </div>

                    <!-- 3. Dynamic Nutrition Breakdown Cards & Donut Chart -->
                    <div class="space-y-4 py-5">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xs font-black uppercase tracking-wider text-forest-950 font-display">Rincian Kandungan Nutrisi Porsi</h3>
                            <span class="text-[11px] text-emerald-800 font-bold font-display">Kalkulasi Otomatis</span>
                        </div>

                        <!-- 5 Bento Cards for Macros & Caffeine -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                            <!-- Kalori -->
                            <div class="p-4 rounded-2xl bg-cream-100/90 border border-cream-300/80 text-center shadow-xs">
                                <span class="block text-[10px] text-emerald-900 uppercase font-extrabold tracking-wider font-display">Kalori</span>
                                <span class="text-2xl font-black text-forest-950 mt-1 block font-display" id="displayCals">{{ $nutrition['calories'] }}</span>
                                <span class="text-[10px] text-charcoal-muted font-medium">kkal</span>
                            </div>

                            <!-- Protein -->
                            <div class="p-4 rounded-2xl bg-blue-50/80 border border-blue-200 text-center shadow-xs">
                                <span class="block text-[10px] text-blue-900 uppercase font-extrabold tracking-wider font-display">Protein</span>
                                <span class="text-2xl font-black text-blue-950 mt-1 block font-display" id="displayProt">{{ $nutrition['protein'] }}</span>
                                <span class="text-[10px] text-charcoal-muted font-medium">gram</span>
                            </div>

                            <!-- Karbohidrat -->
                            <div class="p-4 rounded-2xl bg-amber-50/80 border border-amber-200 text-center shadow-xs">
                                <span class="block text-[10px] text-amber-900 uppercase font-extrabold tracking-wider font-display">Karbo</span>
                                <span class="text-2xl font-black text-amber-950 mt-1 block font-display" id="displayCarbs">{{ $nutrition['carbohydrates'] }}</span>
                                <span class="text-[10px] text-charcoal-muted font-medium">gram</span>
                            </div>

                            <!-- Lemak -->
                            <div class="p-4 rounded-2xl bg-rose-50/80 border border-rose-200 text-center shadow-xs">
                                <span class="block text-[10px] text-rose-900 uppercase font-extrabold tracking-wider font-display">Lemak</span>
                                <span class="text-2xl font-black text-rose-950 mt-1 block font-display" id="displayFat">{{ $nutrition['fat'] }}</span>
                                <span class="text-[10px] text-charcoal-muted font-medium">gram</span>
                            </div>

                            <!-- Kafein -->
                            <div class="p-4 rounded-2xl bg-purple-50/80 border border-purple-200 text-center shadow-xs">
                                <span class="block text-[10px] text-purple-900 uppercase font-extrabold tracking-wider font-display">Kafein</span>
                                <span class="text-2xl font-black text-purple-950 mt-1 block font-display" id="displayCaffeine">{{ $nutrition['caffeine'] ?? 0 }}</span>
                                <span class="text-[10px] text-charcoal-muted font-medium">mg</span>
                            </div>
                        </div>

                        <!-- Macro Donut Chart & Distribution -->
                        <div class="p-6 rounded-3xl bg-cream-100/90 border border-cream-300/80 flex flex-col sm:flex-row items-center justify-around gap-6">
                            <div class="w-32 h-32 relative">
                                <canvas id="macroDonutChart"></canvas>
                            </div>
                            <div class="space-y-2 text-xs flex-1 max-w-xs font-display">
                                <div class="flex items-center justify-between p-2.5 rounded-xl bg-blue-50 border border-blue-200">
                                    <div class="flex items-center gap-2">
                                        <span class="w-3 h-3 rounded-full bg-blue-600"></span>
                                        <span class="font-bold text-forest-950">Protein</span>
                                    </div>
                                    <strong class="text-blue-950" id="legendProt">{{ $nutrition['protein'] }}g</strong>
                                </div>
                                <div class="flex items-center justify-between p-2.5 rounded-xl bg-amber-50 border border-amber-200">
                                    <div class="flex items-center gap-2">
                                        <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                                        <span class="font-bold text-forest-950">Karbohidrat</span>
                                    </div>
                                    <strong class="text-amber-950" id="legendCarbs">{{ $nutrition['carbohydrates'] }}g</strong>
                                </div>
                                <div class="flex items-center justify-between p-2.5 rounded-xl bg-rose-50 border border-rose-200">
                                    <div class="flex items-center gap-2">
                                        <span class="w-3 h-3 rounded-full bg-rose-500"></span>
                                        <span class="font-bold text-forest-950">Lemak</span>
                                    </div>
                                    <strong class="text-rose-950" id="legendFat">{{ $nutrition['fat'] }}g</strong>
                                </div>
                                <div class="text-[11px] text-charcoal-light text-right pt-0.5 font-sans">
                                    Serat Pangan: <span id="displayFiber" class="font-bold text-forest-950">{{ $nutrition['fiber'] ?? '0' }}</span> g
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Pilihan Waktu Makan & Tombol Simpan -->
                    <div class="space-y-4 pt-5 border-t border-cream-300/80">
                        <div>
                            <label class="block text-xs font-black uppercase tracking-wider text-forest-950 mb-3 font-display">
                                Waktu Makan Konsumsi:
                            </label>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 font-display">
                                <label class="flex flex-col items-center justify-center p-3.5 rounded-2xl border border-cream-300 bg-white cursor-pointer hover:border-emerald-700 transition group has-[:checked]:border-forest-900 has-[:checked]:bg-gradient-to-br has-[:checked]:from-forest-900 has-[:checked]:to-emerald-950 has-[:checked]:text-white shadow-xs">
                                    <input type="radio" name="meal_type" value="sarapan" class="sr-only">
                                    <i data-lucide="sunrise" class="w-4 h-4 text-amber-500 mb-1 group-has-[:checked]:text-amber-300"></i>
                                    <span class="text-xs font-bold text-charcoal group-has-[:checked]:text-white">Sarapan</span>
                                </label>
                                <label class="flex flex-col items-center justify-center p-3.5 rounded-2xl border border-cream-300 bg-white cursor-pointer hover:border-emerald-700 transition group has-[:checked]:border-forest-900 has-[:checked]:bg-gradient-to-br has-[:checked]:from-forest-900 has-[:checked]:to-emerald-950 has-[:checked]:text-white shadow-xs">
                                    <input type="radio" name="meal_type" value="makan_siang" checked class="sr-only">
                                    <i data-lucide="sun" class="w-4 h-4 text-emerald-600 mb-1 group-has-[:checked]:text-emerald-300"></i>
                                    <span class="text-xs font-bold text-charcoal group-has-[:checked]:text-white">Makan Siang</span>
                                </label>
                                <label class="flex flex-col items-center justify-center p-3.5 rounded-2xl border border-cream-300 bg-white cursor-pointer hover:border-emerald-700 transition group has-[:checked]:border-forest-900 has-[:checked]:bg-gradient-to-br has-[:checked]:from-forest-900 has-[:checked]:to-emerald-950 has-[:checked]:text-white shadow-xs">
                                    <input type="radio" name="meal_type" value="makan_malam" class="sr-only">
                                    <i data-lucide="moon" class="w-4 h-4 text-indigo-500 mb-1 group-has-[:checked]:text-indigo-200"></i>
                                    <span class="text-xs font-bold text-charcoal group-has-[:checked]:text-white">Makan Malam</span>
                                </label>
                                <label class="flex flex-col items-center justify-center p-3.5 rounded-2xl border border-cream-300 bg-white cursor-pointer hover:border-emerald-700 transition group has-[:checked]:border-forest-900 has-[:checked]:bg-gradient-to-br has-[:checked]:from-forest-900 has-[:checked]:to-emerald-950 has-[:checked]:text-white shadow-xs">
                                    <input type="radio" name="meal_type" value="camilan" class="sr-only">
                                    <i data-lucide="cookie" class="w-4 h-4 text-purple-500 mb-1 group-has-[:checked]:text-purple-200"></i>
                                    <span class="text-xs font-bold text-charcoal group-has-[:checked]:text-white">Camilan</span>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="w-full flex items-center justify-center gap-2.5 py-4 rounded-2xl bg-gradient-to-r from-forest-900 via-emerald-900 to-forest-850 text-white font-extrabold text-sm shadow-xl shadow-forest-950/20 hover:scale-[1.01] hover:shadow-2xl transition border border-emerald-600/40 font-display">
                            <i data-lucide="bookmark-plus" class="w-5 h-5 text-emerald-300"></i>
                            <span>Simpan ke Jurnal Makan Harian</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    let macroChart = null;

    // Nilai dasar per 100g
    let baseCals = {{ $selectedFood ? $selectedFood->calories_per_100g : ($nutrition['calories'] / max(0.1, ($portionGrams / 100))) }};
    let baseProt = {{ $selectedFood ? $selectedFood->protein_per_100g : ($nutrition['protein'] / max(0.1, ($portionGrams / 100))) }};
    let baseCarbs = {{ $selectedFood ? $selectedFood->carbohydrates_per_100g : ($nutrition['carbohydrates'] / max(0.1, ($portionGrams / 100))) }};
    let baseFat = {{ $selectedFood ? $selectedFood->fat_per_100g : ($nutrition['fat'] / max(0.1, ($portionGrams / 100))) }};
    let baseFiber = {{ $selectedFood && $selectedFood->fiber_per_100g ? $selectedFood->fiber_per_100g : 0 }};
    let baseCaffeine = {{ $selectedFood && $selectedFood->caffeine_mg ? $selectedFood->caffeine_mg : (($nutrition['caffeine'] ?? 0) / max(0.1, ($portionGrams / 100))) }};

    function recalculateNutrition(grams) {
        const factor = grams / 100.0;
        const cals = (baseCals * factor).toFixed(1);
        const prot = (baseProt * factor).toFixed(1);
        const carbs = (baseCarbs * factor).toFixed(1);
        const fat = (baseFat * factor).toFixed(1);
        const fiber = (baseFiber * factor).toFixed(1);
        const caffeine = (baseCaffeine * factor).toFixed(1);

        document.getElementById('displayCals').textContent = cals;
        document.getElementById('displayProt').textContent = prot;
        document.getElementById('displayCarbs').textContent = carbs;
        document.getElementById('displayFat').textContent = fat;
        document.getElementById('displayFiber').textContent = fiber;
        const caffeineEl = document.getElementById('displayCaffeine');
        if (caffeineEl) caffeineEl.textContent = caffeine;

        document.getElementById('legendProt').textContent = prot + 'g';
        document.getElementById('legendCarbs').textContent = carbs + 'g';
        document.getElementById('legendFat').textContent = fat + 'g';

        document.getElementById('portion_grams_field').value = grams;

        // Update Chart
        if (macroChart) {
            macroChart.data.datasets[0].data = [parseFloat(prot), parseFloat(carbs), parseFloat(fat)];
            macroChart.update();
        }
    }

    function syncPortionSlider(val) {
        val = Math.max(10, Math.min(2000, parseFloat(val) || 10));
        document.getElementById('portionSlider').value = val;
        recalculateNutrition(val);
    }

    function syncPortionInput(val) {
        document.getElementById('portionInput').value = val;
        recalculateNutrition(val);
    }

    function setPortion(val) {
        document.getElementById('portionInput').value = val;
        document.getElementById('portionSlider').value = val;
        recalculateNutrition(val);
    }

    function onFoodSelectionChanged(select) {
        const opt = select.options[select.selectedIndex];
        if (opt && opt.value) {
            baseCals = parseFloat(opt.getAttribute('data-cals')) || 0;
            baseProt = parseFloat(opt.getAttribute('data-prot')) || 0;
            baseCarbs = parseFloat(opt.getAttribute('data-carbs')) || 0;
            baseFat = parseFloat(opt.getAttribute('data-fat')) || 0;
            baseFiber = parseFloat(opt.getAttribute('data-fiber')) || 0;
            baseCaffeine = parseFloat(opt.getAttribute('data-caffeine')) || 0;
        }
        const currentGrams = parseFloat(document.getElementById('portionInput').value) || 200;
        recalculateNutrition(currentGrams);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('macroDonutChart');
        if (ctx) {
            macroChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Protein', 'Karbohidrat', 'Lemak'],
                    datasets: [{
                        data: [
                            parseFloat(document.getElementById('displayProt').textContent),
                            parseFloat(document.getElementById('displayCarbs').textContent),
                            parseFloat(document.getElementById('displayFat').textContent)
                        ],
                        backgroundColor: ['#2563EB', '#D97706', '#E11D48'],
                        borderWidth: 0,
                    }]
                },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '72%',
                        plugins: {
                            legend: { display: false }
                        }
                    }
                });
            }
        });

        function copyNutritionSummary() {
            const name = "{{ $scan->identified_food_name }}";
            const grams = document.getElementById('portionInput').value;
            const cals = document.getElementById('displayCals').textContent;
            const prot = document.getElementById('displayProt').textContent;
            const carbs = document.getElementById('displayCarbs').textContent;
            const fat = document.getElementById('displayFat').textContent;

            const text = `🥗 *Hasil NutriScan AI: ${name}* (${grams}g)\n🔥 Kalori: ${cals} kkal\n🥩 Protein: ${prot}g\n🍚 Karbo: ${carbs}g\n🥑 Lemak: ${fat}g\n\nAnalisis cerdas via NutriScan AI.`;

            navigator.clipboard.writeText(text).then(() => {
                if (window.playNutriSound) window.playNutriSound('pop');
                if (window.showNutriToast) {
                    window.showNutriToast('Tersalin ke Clipboard!', 'Ringkasan nutrisi siap dibagikan.', 'success');
                }
            }).catch(() => {
                alert('Gagal menyalin ringkasan.');
            });
        }
    </script>
@endsection
