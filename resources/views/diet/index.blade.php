@extends('layouts.app')

@section('title', 'Program Diet — NutriScan AI')
@section('page_title', 'Program Diet Personal')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="aesthetic-card rounded-[2.5rem] p-7 sm:p-9 bg-gradient-to-br from-forest-950 to-emerald-900 text-white">
        <p class="text-xs uppercase tracking-wider text-emerald-300 font-bold">Rencana berbasis target Anda</p>
        <h2 class="text-2xl sm:text-3xl font-black mt-2">Program diet harian yang realistis</h2>
        <p class="text-sm text-emerald-100 mt-3 max-w-2xl">Gunakan pembagian porsi ini sebagai panduan, lalu sesuaikan dengan hasil scan AI, rasa lapar, aktivitas, dan preferensi makanan Anda.</p>
        @if($goal->dietary_preferences)
            <div class="mt-5 p-4 rounded-2xl bg-white/10 border border-white/15 text-sm">Preferensi: <strong>{{ $goal->dietary_preferences }}</strong></div>
        @endif
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach([
            ['Kalori', 'calories', $goal->calorie_goal, 'kkal'],
            ['Protein', 'protein', $goal->protein_goal, 'g'],
            ['Karbohidrat', 'carbohydrates', $goal->carbohydrates_goal, 'g'],
            ['Lemak', 'fat', $goal->fat_goal, 'g'],
        ] as [$label, $key, $target, $unit])
            <div class="aesthetic-card rounded-3xl p-5">
                <p class="text-[10px] uppercase tracking-wider text-charcoal-muted font-bold">{{ $label }}</p>
                <p class="text-2xl font-black text-forest-950 mt-2">{{ round($consumed[$key]) }} <span class="text-xs font-semibold">/ {{ $target }} {{ $unit }}</span></p>
                <p class="text-xs text-emerald-800 mt-2 font-semibold">Sisa {{ round($remaining[$key]) }} {{ $unit }}</p>
            </div>
        @endforeach
    </div>

    <div class="aesthetic-card rounded-[2.5rem] p-7 sm:p-9">
        <h3 class="text-base font-black text-forest-950">Pembagian target makan</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-5">
            @foreach($mealTargets as $meal => $calories)
                <div class="rounded-2xl bg-cream-100 border border-cream-300 p-5">
                    <p class="text-sm font-bold text-forest-950">{{ $meal }}</p>
                    <p class="text-2xl font-black text-emerald-800 mt-2">{{ $calories }} <span class="text-xs">kkal</span></p>
                    <p class="text-xs text-charcoal-muted mt-2">Prioritaskan protein, sayur, dan air putih.</p>
                </div>
            @endforeach
        </div>
    </div>

    <div class="aesthetic-card rounded-[2.5rem] p-7 sm:p-9">
        <div class="flex items-center justify-between gap-3">
            <div><h3 class="text-base font-black text-forest-950">Catatan konsumsi hari ini</h3><p class="text-xs text-charcoal-muted mt-1">Data berasal dari Food Diary.</p></div>
            <a href="{{ route('scanner.index') }}" class="px-4 py-2 rounded-xl bg-emerald-800 text-white text-xs font-bold">Scan makanan</a>
        </div>
        <div class="mt-5 space-y-3">
            @forelse($meals as $meal)
                <div class="flex items-center justify-between gap-3 p-4 rounded-2xl bg-cream-100 border border-cream-200 text-sm">
                    <div><p class="font-bold text-forest-950">{{ $meal->custom_food_name ?: $meal->food?->name ?: 'Makanan' }}</p><p class="text-xs text-charcoal-muted">{{ str_replace('_', ' ', ucfirst($meal->meal_type)) }} · {{ $meal->portion_grams }}g</p></div>
                    <strong class="text-emerald-800">{{ round($meal->calories) }} kkal</strong>
                </div>
            @empty
                <p class="text-sm text-charcoal-muted py-4">Belum ada makanan yang dicatat hari ini.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
