<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

use App\Models\Food;
use Illuminate\Contracts\Console\Kernel;

echo 'Total foods: '.Food::count().PHP_EOL;
echo 'Berkafein (>0): '.Food::where('caffeine_mg', '>', 0)->count().PHP_EOL;
echo '---'.PHP_EOL;
foreach (Food::where('caffeine_mg', '>', 0)->orderByDesc('caffeine_mg')->get() as $f) {
    echo str_pad($f->name, 40).' => '.$f->caffeine_mg.' mg/100g'.PHP_EOL;
}
