<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AssistantChatTest extends TestCase
{
    use RefreshDatabase;

    public function test_chat_uses_fallback_model_when_primary_model_is_unavailable(): void
    {
        config()->set('services.nutriscan_ai.provider', '9router');
        config()->set('services.nutriscan_ai.base_url', 'https://ai.test/v1');
        config()->set('services.nutriscan_ai.api_key', 'test-key');
        config()->set('services.nutriscan_ai.model', 'primary-model');
        config()->set('services.nutriscan_ai.fallback_model', 'fallback-model');
        Http::preventStrayRequests();
        Http::fake([
            'https://ai.test/v1/chat/completions' => Http::sequence()
                ->push(['error' => ['message' => 'temporarily unavailable']], 503)
                ->push([
                    'choices' => [['message' => ['content' => 'Halo, saya siap membantu kebutuhan gizi Anda.']]],
                ]),
        ]);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/assistant/chat', [
            'messages' => [
                ['role' => 'user', 'content' => 'Halo'],
            ],
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'is_demo' => false,
                'reply' => 'Halo, saya siap membantu kebutuhan gizi Anda.',
                'error_message' => null,
            ]);
        Http::assertSentCount(2);
        Http::assertSent(fn (Request $request): bool => $request['model'] === 'fallback-model');
    }

    public function test_chat_returns_local_nutrition_guidance_when_all_models_are_unavailable(): void
    {
        config()->set('services.nutriscan_ai.provider', '9router');
        config()->set('services.nutriscan_ai.base_url', 'https://ai.test/v1');
        config()->set('services.nutriscan_ai.api_key', 'test-key');
        config()->set('services.nutriscan_ai.model', 'primary-model');
        config()->set('services.nutriscan_ai.fallback_model', 'fallback-model');
        Http::preventStrayRequests();
        Http::fake([
            'https://ai.test/v1/chat/completions' => Http::response([
                'error' => ['message' => 'temporarily unavailable'],
            ], 503),
        ]);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/assistant/chat', [
            'messages' => [
                ['role' => 'user', 'content' => 'Bagaimana cara mencukupi protein 70 gram sehari?'],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('is_demo', true)
            ->assertJsonPath('error_message', null)
            ->assertJsonFragment(['reply' => "Saat layanan AI sedang sibuk, berikut panduan praktis untuk mencukupi protein dari lauk lokal.\n\nTarget 70 g protein dapat dibagi menjadi 20–25 g setiap makan utama:\n- Sarapan: 2 telur + 1 gelas susu, sekitar 20 g protein.\n- Siang: 100 g ayam atau ikan + nasi dan sayur, sekitar 25–30 g.\n- Malam: 100 g tempe + 100 g tahu, sekitar 25–30 g.\n\nAlternatif murah: telur, tempe, tahu, ikan kembung, tongkol, ayam, susu, dan kacang-kacangan. Angka dapat berbeda menurut ukuran, resep, dan cara memasak."]);
    }
}
