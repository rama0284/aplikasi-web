<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Food extends Model
{
    use HasFactory;

    protected $table = 'foods';

    protected $fillable = [
        'name',
        'category',
        'calories_per_100g',
        'protein_per_100g',
        'carbohydrates_per_100g',
        'fat_per_100g',
        'fiber_per_100g',
        'sugar_g',
        'sodium_mg',
        'caffeine_mg',
        'serving_size',
        'health_grade',
        'icon_emoji',
        'description',
        'nutrition_source',
    ];

    protected function casts(): array
    {
        return [
            'calories_per_100g' => 'float',
            'protein_per_100g' => 'float',
            'carbohydrates_per_100g' => 'float',
            'fat_per_100g' => 'float',
            'fiber_per_100g' => 'float',
            'sugar_g' => 'float',
            'sodium_mg' => 'float',
            'caffeine_mg' => 'float',
        ];
    }

    /**
     * Hitung nutrisi untuk berat porsi tertentu dalam gram.
     * Rumus: nutrisi aktual = nutrisi per 100 gram * berat porsi / 100
     */
    public function calculateForPortion(float $portionGrams): array
    {
        $factor = max(0, $portionGrams) / 100.0;

        return [
            'portion_grams' => round($portionGrams, 1),
            'calories' => round($this->calories_per_100g * $factor, 1),
            'protein' => round($this->protein_per_100g * $factor, 1),
            'carbohydrates' => round($this->carbohydrates_per_100g * $factor, 1),
            'fat' => round($this->fat_per_100g * $factor, 1),
            'fiber' => $this->fiber_per_100g !== null ? round($this->fiber_per_100g * $factor, 1) : 0,
            'sugar' => $this->sugar_g !== null ? round($this->sugar_g * $factor, 1) : 0,
            'sodium' => $this->sodium_mg !== null ? round($this->sodium_mg * $factor, 1) : 0,
            'caffeine' => $this->caffeine_mg !== null ? round($this->caffeine_mg * $factor, 1) : 0,
        ];
    }

    /**
     * Badge visual & pesan edukasi status kafein per porsi.
     * Ambang mengikuti referensi FDA (sehat bagi dewasa umumnya <= 400 mg/hari).
     */
    public function getCaffeineBadgeAttribute(float $portionGrams = 100.0): array
    {
        $mg = ($this->caffeine_mg ?? 0) * max(0, $portionGrams) / 100.0;

        return match (true) {
            $this->caffeine_mg === null || (float) $this->caffeine_mg <= 0.0 => [
                'bg' => 'bg-stone-100 text-stone-600 border-stone-200',
                'icon' => 'circle-slash-2',
                'label' => 'Bebas Kafein',
                'level' => 'none',
                'amount' => 0.0,
            ],
            $mg <= 50.0 => [
                'bg' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                'icon' => 'coffee',
                'label' => 'Kafein Rendah',
                'level' => 'low',
                'amount' => round($mg, 1),
            ],
            $mg <= 150.0 => [
                'bg' => 'bg-amber-100 text-amber-800 border-amber-300',
                'icon' => 'coffee',
                'label' => 'Kafein Sedang',
                'level' => 'medium',
                'amount' => round($mg, 1),
            ],
            default => [
                'bg' => 'bg-rose-100 text-rose-800 border-rose-300',
                'icon' => 'alert-triangle',
                'label' => 'Kafein Tinggi',
                'level' => 'high',
                'amount' => round($mg, 1),
            ],
        };
    }

    /**
     * Badge visual status grade kesehatan
     */
    public function getGradeBadgeAttribute(): array
    {
        return match ($this->health_grade) {
            'A' => ['bg' => 'bg-emerald-100 text-emerald-800 border-emerald-300', 'label' => 'Sangat Sehat (Grade A)'],
            'B' => ['bg' => 'bg-teal-100 text-teal-800 border-teal-300', 'label' => 'Baik / Seimbang (Grade B)'],
            'C' => ['bg' => 'bg-amber-100 text-amber-800 border-amber-300', 'label' => 'Konsumsi Wajar (Grade C)'],
            'D' => ['bg' => 'bg-rose-100 text-rose-800 border-rose-300', 'label' => 'Batasi Konsumsi (Grade D)'],
            default => ['bg' => 'bg-stone-100 text-stone-800 border-stone-300', 'label' => 'Grade ' . ($this->health_grade ?: 'A')],
        };
    }

    /**
     * Peta kata kunci nama makanan ke file foto real di public/images/foods.
     * HANYA berisi pemetaan yang benar-benar SESUAI antara nama dan gambar,
     * agar tidak terjadi kesalahan tampil (mis. "Kopi" tampil sebagai "Salad").
     * Urutan penting: kata kunci yang lebih spesifik harus lebih dulu.
     */
    public const IMAGE_MAP = [
        // Olahan nasi
        'nasi goreng'      => 'nasi-goreng.jpg',
        // Mie & pasta
        'mie goreng'       => 'mie-goreng.jpg',
        'spaghetti'        => 'pasta.jpg',
        'bolognese'        => 'pasta.jpg',
        'pasta'            => 'pasta.jpg',
        // Ayam
        'dada ayam'        => 'ayam-bakar.jpg',
        'ayam bakar'       => 'ayam-bakar.jpg',
        'ayam goreng'      => 'ayam-geprek.jpg',
        'ayam geprek'      => 'ayam-geprek.jpg',
        'geprek'           => 'ayam-geprek.jpg',
        // Daging
        'rendang'          => 'rendang.jpg',
        'sate'             => 'sate-ayam.jpg',
        // Telur, tempe, tahu
        'telur dadar'      => 'telur-dadar.jpg',
        'tempe'            => 'tempe-tahu.jpg',
        'tahu'             => 'tempe-tahu.jpg',
        // Berkuah
        'soto'             => 'soto-ayam.jpg',
        'bakso'            => 'bakso.jpg',
        'batagor'          => 'bakso.jpg',
        'siomay'           => 'bakso.jpg',
        // Sayuran
        'bayam'            => 'sayur-bayam.jpg',
        'kangkung'         => 'sayur-bayam.jpg',
        'capcay'           => 'sayur-bayam.jpg',
        'sayur asem'       => 'sayur-bayam.jpg',
        'urap'             => 'sayur-bayam.jpg',
        'pecel'            => 'sayur-bayam.jpg',
        'lalapan'          => 'sayur-bayam.jpg',
        'sayur'            => 'sayur-bayam.jpg',
        'gado-gado'        => 'salad.jpg',
        'salad'            => 'salad.jpg',
        // Lontong sayur tidak punya foto khusus -> biarkan placeholder netral
        // Buah (hanya yang punya foto tepat)
        'pisang'           => 'pisang.jpg',
        'apel'             => 'apel.jpg',
        // Camilan & jajanan
        'martabak'         => 'martabak.jpg',
        'burger'           => 'burger.jpg',
        'pizza'            => 'pizza.jpg',
        'risoles'          => 'martabak.jpg',
        'lumpia'           => 'martabak.jpg',
        'kue'              => 'martabak.jpg',
        'onde'             => 'martabak.jpg',
        'klepon'           => 'martabak.jpg',
        'donat'            => 'martabak.jpg',
        'roti'             => 'martabak.jpg',
    ];

    /**
     * Warna & ikon kategori untuk placeholder SVG saat tidak ada foto yang tepat.
     * Format: [warna-hex, path-data-ikon-svg]
     */
    public const CATEGORY_ICONS = [
        'Makanan Pokok' => ['#065f46', 'rice'],
        'Lauk Pauk'     => ['#b45309', 'beef'],
        'Sayuran'       => ['#15803d', 'leaf'],
        'Buah-buahan'   => ['#c2410c', 'apple'],
        'Camilan'       => ['#be185d', 'cookie'],
        'Camilan Sehat' => ['#7c3aed', 'cookie'],
        'Minuman'       => ['#0369a1', 'cup'],
        'Minuman Sehat' => ['#0e7490', 'cup'],
    ];

    /**
     * URL gambar makanan. Jika ada foto yang SESUAI akan digunakan;
     * jika tidak, dikembalikan placeholder SVG berlabel agar tampilan
     * tetap rapi dan tidak menyesatkan.
     */
    public function imageUrl(): string
    {
        $name = strtolower((string) $this->name);

        foreach (self::IMAGE_MAP as $keyword => $file) {
            if (str_contains($name, $keyword)) {
                if (file_exists(public_path('images/foods/' . $file))) {
                    return asset('images/foods/' . $file);
                }
            }
        }

        return $this->placeholderUrl();
    }

    /**
     * Placeholder SVG berlabel nama makanan + ikon kategori.
     * Dirender sebagai data-URI sehingga tidak butuh file tambahan.
     */
    public function placeholderUrl(): string
    {
        [$color] = self::CATEGORY_ICONS[$this->category] ?? ['#047857', 'plate'];
        $svg = $this->placeholderSvg($color);

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    /**
     * Bangun SVG placeholder (latar gradien lembut + ikon peralatan makan).
     */
    protected function placeholderSvg(string $color): string
    {
        return <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" width="400" height="400" viewBox="0 0 400 400" role="img" aria-label="Ilustrasi makanan">
          <defs>
            <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
              <stop offset="0" stop-color="{$color}" stop-opacity="0.16"/>
              <stop offset="1" stop-color="{$color}" stop-opacity="0.05"/>
            </linearGradient>
          </defs>
          <rect width="400" height="400" fill="#f4f2ea"/>
          <rect width="400" height="400" fill="url(#g)"/>
          <circle cx="200" cy="192" r="86" fill="none" stroke="{$color}" stroke-width="7" stroke-opacity="0.55"/>
          <circle cx="200" cy="192" r="58" fill="none" stroke="{$color}" stroke-width="4" stroke-opacity="0.3"/>
          <path d="M150 108 v64 a16 16 0 0 0 32 0 v-64" fill="none" stroke="{$color}" stroke-width="7" stroke-linecap="round" stroke-opacity="0.55"/>
          <path d="M166 108 v96" fill="none" stroke="{$color}" stroke-width="7" stroke-linecap="round" stroke-opacity="0.55"/>
          <path d="M252 108 v168" fill="none" stroke="{$color}" stroke-width="7" stroke-linecap="round" stroke-opacity="0.55"/>
          <path d="M252 108 q30 6 30 42 q0 26 -30 32" fill="none" stroke="{$color}" stroke-width="7" stroke-linecap="round" stroke-linejoin="round" stroke-opacity="0.55"/>
        </svg>
        SVG;
    }

    public function mealLogs(): HasMany
    {
        return $this->hasMany(MealLog::class);
    }

    public function foodScans(): HasMany
    {
        return $this->hasMany(FoodScan::class);
    }
}
