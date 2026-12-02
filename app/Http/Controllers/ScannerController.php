<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\FoodScan;
use App\Models\MealLog;
use App\Services\AIServiceInterface;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use League\Flysystem\AwsS3V3\AwsS3V3Adapter;

class ScannerController extends Controller
{
    protected AIServiceInterface $aiService;

    public function __construct(AIServiceInterface $aiService)
    {
        $this->aiService = $aiService;
    }

    /**
     * Tampilan form pengunggah foto makanan.
     */
    public function index(): View
    {
        $isAiConfigured = $this->aiService->isConfigured();
        $isDemoMode = (bool) config('services.nutriscan_ai.demo_mode', true);

        return view('scanner.index', compact('isAiConfigured', 'isDemoMode'));
    }

    /**
     * Proses analisis foto makanan melalui AI Vision.
     */
    public function analyze(Request $request): RedirectResponse
    {
        $request->validate([
            'image' => [
                'required',
                'file',
                'image',
                'mimes:jpeg,png,webp',
                'max:4096',
            ],
        ], [
            'image.required' => 'Silakan pilih foto makanan yang ingin dianalisis.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar yang didukung hanya JPEG, PNG, dan WEBP.',
            'image.max' => 'Ukuran gambar tidak boleh melebihi 4 MB. Kompres foto terlebih dahulu jika terlalu besar.',
        ]);

        $file = $request->file('image');
        $disk = Storage::disk('ai_scans');
        $useS3 = $disk->getAdapter() instanceof AwsS3V3Adapter;

        if ($useS3) {
            // Serverless read-only: AI membaca dari path sementara, gambar disimpan ke object storage setelah sukses.
            $localPath = $file->getRealPath();
            $storedPath = $file->hashName('scans');
        } else {
            $storedPath = $file->store('scans', 'ai_scans');
            $localPath = $disk->path($storedPath);
        }

        $aiResult = $this->aiService->identifyFood($localPath, $file->getMimeType(), $file->getClientOriginalName());

        if (! ($aiResult['success'] ?? false) || empty($aiResult['food_name'])) {
            if (! $useS3) {
                $disk->delete($storedPath);
            }

            return back()->with('error', $aiResult['error_message'] ?? 'AI tidak dapat mengidentifikasi makanan pada foto.');
        }

        $imageData = null;
        $imageMimeType = null;

        if ($useS3) {
            $imageContents = file_get_contents($localPath);
            $stored = is_string($imageContents) && $disk->put($storedPath, $imageContents, [
                'ContentType' => $file->getMimeType(),
            ]);

            if (! $stored && is_string($imageContents)) {
                $storedPath = 'database';
                $imageData = base64_encode($imageContents);
                $imageMimeType = $file->getMimeType();
            }

            if (! $stored && $imageData === null) {
                return back()->with('error', 'Foto berhasil dianalisis, tetapi gagal disimpan. Silakan coba lagi.');
            }
        }

        $identifiedName = $aiResult['food_name'];
        $matchedFood = $this->findMatchingFood($identifiedName);

        $scan = FoodScan::create([
            'user_id' => Auth::id(),
            'image_path' => $storedPath,
            'image_data' => $imageData,
            'image_mime_type' => $imageMimeType,
            'identified_food_name' => $identifiedName,
            'food_id' => $matchedFood?->id,
            'estimated_portion_grams' => $aiResult['estimated_portion_grams'],
            'confidence' => $aiResult['confidence'],
            'ai_response' => $aiResult,
            'status' => $aiResult['success'] ? 'completed' : 'failed',
        ]);

        $statusMsg = $aiResult['is_demo']
            ? 'Analisis berhasil disimulasikan dalam [MODE DEMO].'
            : 'Foto makanan berhasil dianalisis oleh AI!';

        return redirect()->route('scanner.result', $scan->id)->with('success', $statusMsg);
    }

    public function image(int $id): Response
    {
        $scan = FoodScan::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($scan->image_data !== null) {
            $encodedImage = is_resource($scan->image_data)
                ? stream_get_contents($scan->image_data)
                : $scan->image_data;
            $imageData = is_string($encodedImage) ? base64_decode($encodedImage, true) : false;
            abort_unless(is_string($imageData), 404);

            return response($imageData)
                ->header('Content-Type', $scan->image_mime_type ?: 'application/octet-stream')
                ->header('Cache-Control', 'private, max-age=300');
        }

        $disk = Storage::disk('ai_scans');
        abort_unless($disk->exists($scan->image_path), 404);

        return response($disk->get($scan->image_path))
            ->header('Content-Type', $disk->mimeType($scan->image_path) ?: 'application/octet-stream')
            ->header('Cache-Control', 'private, max-age=300');
    }

    /**
     * Tampilan hasil scan nutrisi beserta estimasi makronutrien dan opsi porsi.
     */
    public function show(int $id): View
    {
        $scan = FoodScan::with('food')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $allFoods = Food::orderBy('name')->get();
        $selectedFood = $scan->food;

        // Jika belum terhubung ke makanan di database, cari padanan terbaik
        if (! $selectedFood) {
            $matched = $this->findMatchingFood($scan->identified_food_name);
            if ($matched) {
                $selectedFood = $matched;
                $scan->update(['food_id' => $matched->id]);
            }
        }

        // Porsi default dalam gram
        $portionGrams = $scan->estimated_portion_grams ?: 200;

        // Estimasi kafein dari AI (bila tersedia) sebagai cadangan
        $aiCaffeine = is_numeric($scan->ai_response['ai_caffeine'] ?? null)
            ? (float) $scan->ai_response['ai_caffeine']
            : null;

        // Hitung nutrisi awal
        if ($selectedFood) {
            $nutrition = $selectedFood->calculateForPortion($portionGrams);

            // Bila basis data tidak punya data kafein (>0) namun AI mendeteksi kafein,
            // gunakan estimasi AI agar tidak kehilangan informasi.
            if (($nutrition['caffeine'] ?? 0) <= 0 && $aiCaffeine !== null && $aiCaffeine > 0) {
                $nutrition['caffeine'] = round($aiCaffeine, 1);
            }
        } else {
            $nutrition = $this->aiNutritionForPortion($scan, $portionGrams);
        }

        return view('scanner.result', compact('scan', 'selectedFood', 'allFoods', 'portionGrams', 'nutrition'));
    }

    /**
     * Simpan hasil scan ke Food Diary pengguna.
     */
    public function saveToDiary(Request $request, int $id): RedirectResponse
    {
        $scan = FoodScan::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $validated = $request->validate([
            'meal_type' => ['required', 'in:sarapan,makan_siang,makan_malam,camilan'],
            'portion_grams' => ['required', 'numeric', 'min:10', 'max:2000'],
            'food_id' => ['nullable', 'exists:foods,id'],
            'custom_food_name' => ['nullable', 'string', 'max:255'],
            'custom_calories' => ['nullable', 'numeric', 'min:0', 'max:2000'],
            'custom_protein' => ['nullable', 'numeric', 'min:0', 'max:200'],
            'custom_carbs' => ['nullable', 'numeric', 'min:0', 'max:300'],
            'custom_fat' => ['nullable', 'numeric', 'min:0', 'max:200'],
            'custom_fiber' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ], [
            'meal_type.required' => 'Silakan pilih waktu makan.',
            'portion_grams.required' => 'Porsi makanan harus diisi.',
            'portion_grams.min' => 'Porsi minimal adalah 10 gram.',
        ]);

        $portion = (float) $validated['portion_grams'];
        $food = null;

        if (! empty($validated['food_id'])) {
            $food = Food::findOrFail($validated['food_id']);
        }

        $aiCaffeine = is_numeric($scan->ai_response['ai_caffeine'] ?? null)
            ? (float) $scan->ai_response['ai_caffeine']
            : null;

        if ($food) {
            $calc = $food->calculateForPortion($portion);
            $calories = $calc['calories'];
            $protein = $calc['protein'];
            $carbs = $calc['carbohydrates'];
            $fat = $calc['fat'];
            $fiber = $calc['fiber'];
            $caffeine = (float) ($calc['caffeine'] ?? 0);
            // Pakai estimasi AI bila basis data tidak memuat kafein
            if ($caffeine <= 0 && $aiCaffeine !== null && $aiCaffeine > 0) {
                $caffeine = round($aiCaffeine, 1);
            }
            $customName = null;
        } else {
            $nutrition = $this->aiNutritionForPortion($scan, $portion);
            $calories = $request->filled('custom_calories') ? (float) $validated['custom_calories'] : $nutrition['calories'];
            $protein = $request->filled('custom_protein') ? (float) $validated['custom_protein'] : $nutrition['protein'];
            $carbs = $request->filled('custom_carbs') ? (float) $validated['custom_carbs'] : $nutrition['carbohydrates'];
            $fat = $request->filled('custom_fat') ? (float) $validated['custom_fat'] : $nutrition['fat'];
            $fiber = $request->filled('custom_fiber') ? (float) $validated['custom_fiber'] : $nutrition['fiber'];
            $caffeine = $nutrition['caffeine'];
            $customName = $validated['custom_food_name'] ?: $scan->identified_food_name;
        }

        $mealLog = MealLog::create([
            'user_id' => Auth::id(),
            'food_id' => $food?->id,
            'food_scan_id' => $scan->id,
            'custom_food_name' => $customName,
            'meal_type' => $validated['meal_type'],
            'portion_grams' => $portion,
            'calories' => $calories,
            'protein' => $protein,
            'carbohydrates' => $carbs,
            'fat' => $fat,
            'fiber' => $fiber,
            'caffeine_mg' => $caffeine,
            'consumed_at' => Carbon::now(),
        ]);

        // Perbarui relasi food_id pada scan jika sebelumnya belum terhubung
        if ($food && ! $scan->food_id) {
            $scan->update(['food_id' => $food->id]);
        }

        return redirect()->route('diary.index')->with('success', 'Makanan berhasil dicatat ke dalam Food Diary hari ini!');
    }

    private function findMatchingFood(string $identifiedName): ?Food
    {
        $normalizedIdentifiedName = $this->normalizeFoodName($identifiedName);
        $foods = Food::query()->get();

        $exactMatch = $foods->first(
            fn (Food $food): bool => $this->normalizeFoodName($food->name) === $normalizedIdentifiedName
        );

        if ($exactMatch) {
            return $exactMatch;
        }

        return $foods
            ->map(function (Food $food) use ($normalizedIdentifiedName): array {
                $normalizedFoodName = $this->normalizeFoodName($food->name);
                $foodTokens = $this->foodNameTokens($normalizedFoodName);
                $matchedTokens = array_intersect($foodTokens, $this->foodNameTokens($normalizedIdentifiedName));
                $containsFullName = str_contains($normalizedIdentifiedName, $normalizedFoodName);

                $score = count($matchedTokens) * 10;
                $score += $containsFullName && count($foodTokens) >= 2 ? 50 : 0;
                $score += count($matchedTokens) === count($foodTokens) && count($foodTokens) >= 2 ? 200 + (count($foodTokens) * 30) : 0;

                return ['food' => $food, 'score' => $score, 'token_count' => count($foodTokens)];
            })
            ->filter(fn (array $candidate): bool => $candidate['token_count'] >= 2 && $candidate['score'] >= 35)
            ->sortByDesc(fn (array $candidate): array => [$candidate['score'], $candidate['token_count']])
            ->value('food');
    }

    private function normalizeFoodName(string $name): string
    {
        return trim(Str::lower(preg_replace('/[^\pL\pN]+/u', ' ', $name) ?? $name));
    }

    /** @return list<string> */
    private function foodNameTokens(string $name): array
    {
        return array_values(array_unique(array_filter(explode(' ', $name), fn (string $token): bool => mb_strlen($token) > 1)));
    }

    /**
     * @return array{portion_grams: float, calories: float, protein: float, carbohydrates: float, fat: float, fiber: ?float, caffeine: float}
     */
    private function aiNutritionForPortion(FoodScan $scan, float $portionGrams): array
    {
        $sourcePortion = max(1.0, (float) ($scan->estimated_portion_grams ?: $portionGrams));
        $factor = $portionGrams / $sourcePortion;
        $response = $scan->ai_response ?? [];

        return [
            'portion_grams' => $portionGrams,
            'calories' => round(max(0, (float) ($response['ai_calories'] ?? 0)) * $factor, 1),
            'protein' => round(max(0, (float) ($response['ai_protein'] ?? 0)) * $factor, 1),
            'carbohydrates' => round(max(0, (float) ($response['ai_carbs'] ?? 0)) * $factor, 1),
            'fat' => round(max(0, (float) ($response['ai_fat'] ?? 0)) * $factor, 1),
            'fiber' => isset($response['ai_fiber']) ? round(max(0, (float) $response['ai_fiber']) * $factor, 1) : null,
            'caffeine' => round(max(0, (float) ($response['ai_caffeine'] ?? 0)) * $factor, 1),
        ];
    }
}
