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
        Http::assertSent(fn (Request $request): bool => $request['model'] === 'fallback-model'
            && $request['messages'][0]['role'] === 'user'
            && str_contains($request['messages'][0]['content'], '"food_scanner"')
            && str_contains($request['messages'][0]['content'], '"calories_kcal": 2000'));
    }

    public function test_chat_uses_gemini_fallback_model_when_primary_model_reaches_quota(): void
    {
        config()->set('services.nutriscan_ai.provider', 'gemini');
        config()->set('services.nutriscan_ai.api_key', 'test-key');
        config()->set('services.nutriscan_ai.model', 'primary-model');
        config()->set('services.nutriscan_ai.gemini_fallback_model', 'fallback-model');
        Http::preventStrayRequests();
        Http::fake([
            'https://generativelanguage.googleapis.com/v1/models/primary-model:generateContent' => Http::response([], 429),
            'https://generativelanguage.googleapis.com/v1beta/models/primary-model:generateContent' => Http::response([], 429),
            'https://generativelanguage.googleapis.com/v1/models/fallback-model:generateContent' => Http::response([
                'candidates' => [[
                    'content' => ['parts' => [['text' => 'Jawaban dari model Gemini cadangan.']]],
                ]],
            ]),
        ]);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/assistant/chat', [
            'messages' => [
                ['role' => 'user', 'content' => 'Berapa konsumsi saya hari ini?'],
            ],
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'is_demo' => false,
                'reply' => 'Jawaban dari model Gemini cadangan.',
                'error_message' => null,
            ]);
        Http::assertSentCount(3);
    }

    public function test_chat_returns_ai_service_error_when_gemini_is_unavailable(): void
    {
        config()->set('services.nutriscan_ai.provider', 'gemini');
        config()->set('services.nutriscan_ai.api_key', 'test-key');
        config()->set('services.nutriscan_ai.model', 'gemini-test');
        config()->set('services.nutriscan_ai.gemini_fallback_model', '');
        Http::preventStrayRequests();
        Http::fake([
            'https://generativelanguage.googleapis.com/v1/models/gemini-test:generateContent' => Http::response([], 503),
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-test:generateContent' => Http::response([], 503),
        ]);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/assistant/chat', [
            'messages' => [
                ['role' => 'user', 'content' => 'Bagaimana cara menghitung kalori makanan?'],
            ],
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => false,
                'is_demo' => false,
                'reply' => '',
                'error_message' => 'Layanan AI sedang tidak tersedia (503). Silakan coba kembali beberapa saat lagi.',
            ]);
        Http::assertSentCount(2);
    }

    public function test_chat_returns_ai_service_error_when_all_models_are_unavailable(): void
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
            ->assertJson([
                'success' => false,
                'is_demo' => false,
                'reply' => '',
                'error_message' => 'Layanan AI sedang tidak tersedia (503). Silakan coba kembali beberapa saat lagi.',
            ]);
    }
}
