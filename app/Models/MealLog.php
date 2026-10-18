<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MealLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'food_id',
        'food_scan_id',
        'custom_food_name',
        'meal_type',
        'portion_grams',
        'calories',
        'protein',
        'carbohydrates',
        'fat',
        'fiber',
        'caffeine_mg',
        'consumed_at',
    ];

    protected function casts(): array
    {
        return [
            'portion_grams' => 'float',
            'calories' => 'float',
            'protein' => 'float',
            'carbohydrates' => 'float',
            'fat' => 'float',
            'fiber' => 'float',
            'caffeine_mg' => 'float',
            'consumed_at' => 'datetime',
        ];
    }

    /**
     * Label & warna indikator kafein per item log.
     */
    public function getCaffeineBadgeAttribute(): array
    {
        $mg = (float) ($this->caffeine_mg ?? 0);

        return match (true) {
            $mg <= 0.0 => [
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function food(): BelongsTo
    {
        return $this->belongsTo(Food::class);
    }

    public function foodScan(): BelongsTo
    {
        return $this->belongsTo(FoodScan::class);
    }

    /**
     * Get readable display name for the food item.
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->food ? $this->food->name : ($this->custom_food_name ?: 'Makanan Kustom');
    }

    /**
     * URL foto real untuk item makanan pada log ini.
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->food) {
            return $this->food->imageUrl();
        }

        $name = strtolower((string) ($this->custom_food_name ?? ''));

        foreach (Food::IMAGE_MAP as $keyword => $file) {
            if (str_contains($name, $keyword)) {
                if (file_exists(public_path('images/foods/' . $file))) {
                    return asset('images/foods/' . $file);
                }
            }
        }

        // Placeholder netral (tanpa foto yang salah) untuk makanan kustom.
        $svg = <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" width="400" height="400" viewBox="0 0 400 400" role="img" aria-label="Ilustrasi makanan">
          <rect width="400" height="400" fill="#f4f2ea"/>
          <circle cx="200" cy="192" r="86" fill="none" stroke="#047857" stroke-width="7" stroke-opacity="0.5"/>
          <circle cx="200" cy="192" r="58" fill="none" stroke="#047857" stroke-width="4" stroke-opacity="0.28"/>
          <path d="M150 108 v64 a16 16 0 0 0 32 0 v-64" fill="none" stroke="#047857" stroke-width="7" stroke-linecap="round" stroke-opacity="0.5"/>
          <path d="M166 108 v96" fill="none" stroke="#047857" stroke-width="7" stroke-linecap="round" stroke-opacity="0.5"/>
          <path d="M252 108 v168" fill="none" stroke="#047857" stroke-width="7" stroke-linecap="round" stroke-opacity="0.5"/>
          <path d="M252 108 q30 6 30 42 q0 26 -30 32" fill="none" stroke="#047857" stroke-width="7" stroke-linecap="round" stroke-linejoin="round" stroke-opacity="0.5"/>
        </svg>
        SVG;

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    /**
     * Get label for Indonesian meal type.
     */
    public function getMealTypeLabelAttribute(): string
    {
        return match ($this->meal_type) {
            'sarapan' => 'Sarapan',
            'makan_siang' => 'Makan Siang',
            'makan_malam' => 'Makan Malam',
            'camilan' => 'Camilan',
            default => ucfirst(str_replace('_', ' ', $this->meal_type)),
        };
    }
}
