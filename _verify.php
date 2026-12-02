<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

use App\Models\Food;
use App\Services\AIService;
use Illuminate\Contracts\Console\Kernel;

$ai = new AIService;

echo '=== UJI DETEKSI AI HEURISTIK (detectSmartFoodFromImage) ==='.PHP_EOL;
$testFiles = [
    'kopi-susu.jpg',
    'espresso.png',
    'IMG_kopi_hitam_2024.jpg',
    'cappuccino.jpg',
    'latte.jpg',
    'americano.jpg',
    'mocha.jpg',
    'es-teh-manis.webp',
    'lemon-tea.jpg',
    'jus-alpukat.jpg',
    'smoothie-mangga.jpg',
    'boba-milk-tea.jpg',
    'wedang-jahe.jpg',
    'es-kelapa-muda.jpg',
    'susu-segar.jpg',
    'bakso.jpg',
    'nasi goreng.jpg',
    'batagor.jpg',
    'pisang-goreng.jpg',
    'foto_random.jpg',
];

function matchToDb(string $name): ?Food
{
    $matched = Food::whereRaw('LOWER(name) = ?', [strtolower($name)])->first();
    if (! $matched) {
        $matched = Food::where('name', 'LIKE', '%'.$name.'%')
            ->orWhereRaw('? LIKE CONCAT("%", name, "%")', [$name])
            ->first();
    }
    if (! $matched) {
        $tokens = array_filter(explode(' ', strtolower(preg_replace('/[^a-z0-9 ]/i', '', $name))));
        $best = 0;
        $bestC = null;
        foreach (Food::all() as $c) {
            $ct = array_filter(explode(' ', strtolower(preg_replace('/[^a-z0-9 ]/i', '', $c->name))));
            $o = count(array_intersect($tokens, $ct));
            if ($o > $best) {
                $best = $o;
                $bestC = $c;
            }
        }
        $matched = $best > 0 ? $bestC : null;
    }

    return $matched;
}

$ok = 0;
$total = 0;
foreach ($testFiles as $fname) {
    $res = $ai->detectSmartFoodFromImage('/nonexistent/'.$fname, $fname);
    $name = $res['food_name'] ?? '-';
    $matched = matchToDb($name);
    $total++;
    if ($matched) {
        $ok++;
    }
    echo str_pad($fname, 26).' => AI: '.str_pad($name, 26)
        .' | DB: '.str_pad($matched ? $matched->name : 'TIDAK ADA', 26)
        .' | '.$res['estimated_portion_grams'].'g'.PHP_EOL;
}

echo PHP_EOL."BERHASIL DICCOCOKKAN KE DB: {$ok}/{$total}".PHP_EOL;
echo 'TOTAL FOODS: '.Food::count().PHP_EOL;
