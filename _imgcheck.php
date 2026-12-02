<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

use App\Models\Food;
use Illuminate\Contracts\Console\Kernel;

$rows = Food::orderBy('category')->orderBy('name')->get();
$withPhoto = 0;
$placeholder = 0;

foreach ($rows as $f) {
    $url = $f->imageUrl();
    $isPhoto = str_contains($url, '/images/foods/');
    $isPhoto ? $withPhoto++ : $placeholder++;

    $kind = $isPhoto ? 'FOTO  ' : 'PLACE ';
    $file = $isPhoto ? basename($url) : '-';
    echo str_pad($kind, 6).str_pad($f->category, 16).str_pad($f->name, 34).$file.PHP_EOL;
}

echo PHP_EOL.'Total: '.$rows->count()." | Pakai foto: $withPhoto | Placeholder: $placeholder".PHP_EOL;
