<?php

namespace Tests\Feature;

use App\Models\Food;
use App\Models\FoodScan;
use App\Models\User;
use App\Services\AIService;
use App\Services\AIServiceInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NutriScanScannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_scanner_page_requires_authentication(): void
    {
        $response = $this->get('/scanner');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_scanner_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/scanner');
        $response->assertStatus(200);
        $response->assertSee('AI Food Scanner');
    }

    public function test_scanner_rejects_invalid_file_upload(): void
    {
        $user = User::factory()->create();

        // Unggah file non-gambar (misal file .txt)
        $file = UploadedFile::fake()->create('document.txt', 100, 'text/plain');

        $response = $this->actingAs($user)->post('/scanner', [
            'image' => $file,
        ]);

        $response->assertSessionHasErrors('image');
    }

    public function test_scanner_processes_image_and_matches_database_food(): void
    {
        Storage::fake('ai_scans');
        $user = User::factory()->create();

        // Buat makanan di database
        $food = Food::create([
            'name' => 'Nasi Ayam Bakar',
            'category' => 'Lauk Pauk',
            'calories_per_100g' => 195.0,
            'protein_per_100g' => 20.0,
            'carbohydrates_per_100g' => 15.0,
            'fat_per_100g' => 6.0,
            'fiber_per_100g' => 1.0,
            'nutrition_source' => 'TKPI',
        ]);

        // Mock AIService
        $mockAi = $this->mock(AIServiceInterface::class);
        $mockAi->shouldReceive('identifyFood')->once()->andReturn([
            'success' => true,
            'is_demo' => false,
            'food_name' => 'Nasi Ayam Bakar',
            'possible_ingredients' => ['Nasi', 'Ayam'],
            'estimated_portion_grams' => 250.0,
            'confidence' => 0.95,
            'notes' => 'Terdeteksi jelas',
            'raw_response' => [],
            'error_message' => null,
        ]);

        $image = UploadedFile::fake()->create('food.jpg', 500, 'image/jpeg');

        $response = $this->actingAs($user)->post('/scanner', [
            'image' => $image,
        ]);

        $this->assertDatabaseHas('food_scans', [
            'user_id' => $user->id,
            'identified_food_name' => 'Nasi Ayam Bakar',
            'food_id' => $food->id,
        ]);

        $scan = FoodScan::where('user_id', $user->id)->first();
        $response->assertRedirect("/scan/{$scan->id}");
    }

    public function test_scanner_matches_food_when_database_name_is_contained_in_ai_name(): void
    {
        Storage::fake('ai_scans');
        $user = User::factory()->create();
        $food = Food::create([
            'name' => 'Matcha Latte',
            'category' => 'Minuman',
            'calories_per_100g' => 60.0,
            'protein_per_100g' => 2.0,
            'carbohydrates_per_100g' => 10.0,
            'fat_per_100g' => 1.5,
        ]);

        $mockAi = $this->mock(AIServiceInterface::class);
        $mockAi->shouldReceive('identifyFood')->once()->andReturn([
            'success' => true,
            'is_demo' => false,
            'food_name' => 'Es Matcha Latte',
            'possible_ingredients' => ['Matcha', 'Susu'],
            'estimated_portion_grams' => 250.0,
            'confidence' => 0.9,
            'notes' => null,
            'raw_response' => [],
            'error_message' => null,
        ]);

        $response = $this->actingAs($user)->post('/scanner', [
            'image' => UploadedFile::fake()->create('matcha.jpg', 500, 'image/jpeg'),
        ]);

        $scan = FoodScan::where('user_id', $user->id)->firstOrFail();
        $response->assertRedirect("/scan/{$scan->id}");
        $this->assertSame($food->id, $scan->food_id);
    }

    public function test_scanner_matches_long_ai_description_to_the_most_specific_food(): void
    {
        Storage::fake('ai_scans');
        $user = User::factory()->create();
        Food::create([
            'name' => 'Sate Ayam',
            'category' => 'Lauk Pauk',
            'calories_per_100g' => 180.0,
            'protein_per_100g' => 20.0,
            'carbohydrates_per_100g' => 5.0,
            'fat_per_100g' => 8.0,
        ]);
        $specificFood = Food::create([
            'name' => 'Sate Ayam Bumbu Kacang',
            'category' => 'Lauk Pauk',
            'calories_per_100g' => 220.0,
            'protein_per_100g' => 18.0,
            'carbohydrates_per_100g' => 12.0,
            'fat_per_100g' => 11.0,
        ]);

        $mockAi = $this->mock(AIServiceInterface::class);
        $mockAi->shouldReceive('identifyFood')->once()->andReturn([
            'success' => true,
            'is_demo' => false,
            'food_name' => 'Sate ayam dengan bumbu kacang, lontong, dan taburan bawang goreng',
            'possible_ingredients' => ['Ayam', 'Bumbu kacang', 'Lontong'],
            'estimated_portion_grams' => 365.0,
            'confidence' => 0.78,
            'notes' => null,
            'raw_response' => [],
            'error_message' => null,
        ]);

        $response = $this->actingAs($user)->post('/scanner', [
            'image' => UploadedFile::fake()->create('sate.jpg', 500, 'image/jpeg'),
        ]);

        $scan = FoodScan::where('user_id', $user->id)->firstOrFail();
        $response->assertRedirect("/scan/{$scan->id}");
        $this->assertSame($specificFood->id, $scan->food_id);
    }

    public function test_ai_uses_google_gemini_for_food_analysis(): void
    {
        config()->set('services.nutriscan_ai.provider', 'gemini');
        config()->set('services.nutriscan_ai.base_url', 'https://generativelanguage.googleapis.com/v1beta');
        config()->set('services.nutriscan_ai.api_key', 'test-gemini-key');
        config()->set('services.nutriscan_ai.model', 'gemini-2.5-flash');
        Http::preventStrayRequests();
        Http::fake([
            'https://generativelanguage.googleapis.com/v1/models/gemini-2.5-flash:generateContent' => Http::response([
                'candidates' => [['content' => ['parts' => [['text' => json_encode([
                    'food_name' => 'Nasi Goreng dengan acar, kerupuk, dan taburan bawang goreng',
                    'estimated_portion_grams' => 300,
                    'confidence' => 0.9,
                    'calories' => 500,
                    'protein_g' => 15,
                    'carbohydrates' => 70,
                    'fat' => 18,
                    'fiber' => 4,
                    'caffeine_mg' => 0,
                    'nutrition_basis' => 'Estimasi visual bahan dan porsi.',
                    'nutrition_confidence' => 0.8,
                ])]]]]],
            ]),
        ]);
        $path = tempnam(sys_get_temp_dir(), 'scan');
        file_put_contents($path, 'image');

        $result = (new AIService)->identifyFood($path, 'image/jpeg');

        unlink($path);
        $this->assertTrue($result['success']);
        $this->assertSame('Nasi Goreng', $result['food_name']);
        Http::assertSent(fn ($request) => $request->hasHeader('x-goog-api-key', 'test-gemini-key'));
    }

    public function test_ai_rejects_incomplete_nutrition_calculation(): void
    {
        config()->set('services.nutriscan_ai.provider', '9router');
        config()->set('services.nutriscan_ai.base_url', 'https://ai.test/v1');
        config()->set('services.nutriscan_ai.api_key', 'test-key');
        config()->set('services.nutriscan_ai.model', 'vision-test');
        Http::preventStrayRequests();
        Http::fake([
            'https://ai.test/v1/chat/completions' => Http::response([
                'choices' => [['message' => ['content' => json_encode([
                    'food_name' => 'Air Isotonik',
                    'estimated_portion_grams' => 500,
                    'confidence' => 0.9,
                    'calories' => 100,
                    'carbohydrates' => 25,
                ])]]],
            ]),
        ]);
        $path = tempnam(sys_get_temp_dir(), 'scan');
        file_put_contents($path, 'image');

        $result = (new AIService)->identifyFood($path, 'image/jpeg');

        unlink($path);
        $this->assertFalse($result['success']);
        $this->assertStringContainsString('tidak valid', $result['error_message']);
    }

    public function test_ai_accepts_complete_consistent_nutrition_calculation(): void
    {
        config()->set('services.nutriscan_ai.provider', '9router');
        config()->set('services.nutriscan_ai.base_url', 'https://ai.test/v1');
        config()->set('services.nutriscan_ai.api_key', 'test-key');
        config()->set('services.nutriscan_ai.model', 'vision-test');
        Http::preventStrayRequests();
        Http::fake([
            'https://ai.test/v1/chat/completions' => Http::response([
                'choices' => [['message' => ['content' => json_encode([
                    'food_name' => 'Air Isotonik',
                    'estimated_portion_grams' => 500,
                    'confidence' => 0.9,
                    'calories' => 100,
                    'protein_g' => 0,
                    'carbohydrates' => 25,
                    'fat' => 0,
                    'fiber' => 0,
                    'caffeine_mg' => 0,
                    'nutrition_basis' => 'Label menyatakan 20 kkal dan 5 g karbohidrat per 100 ml.',
                    'nutrition_confidence' => 0.95,
                ])]]],
            ]),
        ]);
        $path = tempnam(sys_get_temp_dir(), 'scan');
        file_put_contents($path, 'image');

        $result = (new AIService)->identifyFood($path, 'image/jpeg');

        unlink($path);
        $this->assertTrue($result['success']);
        $this->assertSame(0.0, $result['ai_protein']);
        $this->assertSame(25.0, $result['ai_carbs']);
        $this->assertSame(0.95, $result['nutrition_confidence']);
    }

    public function test_ai_accepts_openai_content_parts(): void
    {
        config()->set('services.nutriscan_ai.provider', '9router');
        config()->set('services.nutriscan_ai.base_url', 'https://ai.test/v1');
        config()->set('services.nutriscan_ai.api_key', 'test-key');
        config()->set('services.nutriscan_ai.model', 'vision-test');
        config()->set('services.nutriscan_ai.fallback_model', '');
        Http::preventStrayRequests();
        Http::fake([
            'https://ai.test/v1/chat/completions' => Http::response([
                'choices' => [['message' => ['content' => [[
                    'type' => 'text',
                    'text' => json_encode([
                        'food_name' => 'Sate Ayam dengan lontong dan bawang goreng',
                        'estimated_portion_grams' => 300,
                        'confidence' => 0.9,
                        'calories' => 480,
                        'protein_g' => 30,
                        'carbohydrates' => 45,
                        'fat' => 20,
                        'fiber' => 3,
                        'caffeine_mg' => 0,
                    ]),
                ]]]]],
            ]),
        ]);
        $path = tempnam(sys_get_temp_dir(), 'scan');
        file_put_contents($path, 'image');

        $result = (new AIService)->identifyFood($path, 'image/jpeg');

        unlink($path);
        $this->assertTrue($result['success']);
        $this->assertSame('Sate Ayam', $result['food_name']);
    }

    public function test_failed_ai_analysis_does_not_persist_scan_and_deletes_upload(): void
    {
        Storage::fake('ai_scans');
        $filesBefore = Storage::disk('ai_scans')->allFiles('scans');
        $user = User::factory()->create();

        $mockAi = $this->mock(AIServiceInterface::class);
        $mockAi->shouldReceive('identifyFood')->once()->andReturn([
            'success' => false,
            'food_name' => null,
            'error_message' => 'AI gagal menganalisis gambar.',
        ]);

        $response = $this->actingAs($user)->from('/scanner')->post('/scanner', [
            'image' => UploadedFile::fake()->create('unknown.jpg', 500, 'image/jpeg'),
        ]);

        $response->assertRedirect('/scanner');
        $response->assertSessionHas('error', 'AI gagal menganalisis gambar.');
        $this->assertDatabaseCount('food_scans', 0);
        $this->assertSame($filesBefore, Storage::disk('ai_scans')->allFiles('scans'));
    }

    public function test_single_shared_token_does_not_match_unrelated_database_food(): void
    {
        Storage::fake('ai_scans');
        $user = User::factory()->create();
        Food::create([
            'name' => 'Nasi Ayam Bakar',
            'category' => 'Lauk Pauk',
            'calories_per_100g' => 195.0,
            'protein_per_100g' => 20.0,
            'carbohydrates_per_100g' => 15.0,
            'fat_per_100g' => 6.0,
        ]);

        $mockAi = $this->mock(AIServiceInterface::class);
        $mockAi->shouldReceive('identifyFood')->once()->andReturn([
            'success' => true,
            'is_demo' => false,
            'food_name' => 'Sup Ayam Jagung',
            'possible_ingredients' => ['Ayam', 'Jagung'],
            'estimated_portion_grams' => 250.0,
            'confidence' => 0.72,
            'notes' => null,
            'raw_response' => [],
            'error_message' => null,
        ]);

        $this->actingAs($user)->post('/scanner', [
            'image' => UploadedFile::fake()->create('food.jpg', 500, 'image/jpeg'),
        ]);

        $this->assertDatabaseHas('food_scans', [
            'user_id' => $user->id,
            'identified_food_name' => 'Sup Ayam Jagung',
            'food_id' => null,
        ]);
    }

    public function test_unmatched_isotonic_drink_does_not_receive_generic_food_macros(): void
    {
        $user = User::factory()->create();
        $scan = FoodScan::create([
            'user_id' => $user->id,
            'image_path' => 'scans/isotonic.jpg',
            'identified_food_name' => 'Air Isotonik',
            'estimated_portion_grams' => 500,
            'confidence' => 0.9,
            'ai_response' => [
                'ai_calories' => 100,
                'ai_protein' => 0,
                'ai_carbs' => 25,
                'ai_fat' => 0,
                'ai_fiber' => 0,
                'ai_caffeine' => 0,
            ],
            'status' => 'completed',
        ]);

        $response = $this->actingAs($user)->get("/scan/{$scan->id}");

        $response->assertOk();
        $response->assertViewHas('nutrition', fn (array $nutrition): bool => $nutrition['protein'] === 0.0
            && $nutrition['carbohydrates'] === 25.0
            && $nutrition['fat'] === 0.0);
    }

    public function test_unmatched_scan_without_ai_macros_uses_zero_instead_of_invented_values(): void
    {
        $user = User::factory()->create();
        $scan = FoodScan::create([
            'user_id' => $user->id,
            'image_path' => 'scans/unknown.jpg',
            'identified_food_name' => 'Minuman Tidak Dikenal',
            'estimated_portion_grams' => 500,
            'confidence' => 0.5,
            'ai_response' => [],
            'status' => 'completed',
        ]);

        $response = $this->actingAs($user)->get("/scan/{$scan->id}");

        $response->assertOk();
        $response->assertViewHas('nutrition', fn (array $nutrition): bool => $nutrition['calories'] === 0.0
            && $nutrition['protein'] === 0.0
            && $nutrition['carbohydrates'] === 0.0
            && $nutrition['fat'] === 0.0);
    }

    public function test_user_cannot_access_another_users_scan_result(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $scan = FoodScan::create([
            'user_id' => $user1->id,
            'image_path' => 'scans/sample.jpg',
            'identified_food_name' => 'Nasi Goreng',
            'status' => 'completed',
        ]);

        // User2 mencoba membuka scan milik User1
        $response = $this->actingAs($user2)->get("/scan/{$scan->id}");
        $response->assertStatus(404);

        $imageResponse = $this->actingAs($user2)->get("/scan/{$scan->id}/image");
        $imageResponse->assertStatus(404);
    }

    public function test_user_can_access_their_own_private_scan_image(): void
    {
        Storage::fake('ai_scans');
        $user = User::factory()->create();
        Storage::disk('ai_scans')->put('scans/sample.jpg', 'image-content');

        $scan = FoodScan::create([
            'user_id' => $user->id,
            'image_path' => 'scans/sample.jpg',
            'identified_food_name' => 'Nasi Goreng',
            'status' => 'completed',
        ]);

        $response = $this->actingAs($user)->get("/scan/{$scan->id}/image");

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/jpeg');
        $this->assertSame('image-content', $response->getContent());
    }

    public function test_user_can_access_scan_image_stored_in_database(): void
    {
        $user = User::factory()->create();
        $scan = FoodScan::create([
            'user_id' => $user->id,
            'image_path' => 'database',
            'image_data' => base64_encode('database-image-content'),
            'image_mime_type' => 'image/webp',
            'identified_food_name' => 'Sate Ayam',
            'status' => 'completed',
        ]);

        $response = $this->actingAs($user)->get("/scan/{$scan->id}/image");

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/webp');
        $this->assertSame('database-image-content', $response->getContent());
    }

    public function test_nutrition_calculation_formula(): void
    {
        $food = new Food([
            'name' => 'Ayam Panggang',
            'category' => 'Lauk Pauk',
            'calories_per_100g' => 200.0,
            'protein_per_100g' => 25.0,
            'carbohydrates_per_100g' => 0.0,
            'fat_per_100g' => 10.0,
            'fiber_per_100g' => 0.0,
        ]);

        // Porsi 250 gram: faktor = 2.5
        $calc = $food->calculateForPortion(250);

        $this->assertEquals(500.0, $calc['calories']);
        $this->assertEquals(62.5, $calc['protein']);
        $this->assertEquals(0.0, $calc['carbohydrates']);
        $this->assertEquals(25.0, $calc['fat']);
    }
}
