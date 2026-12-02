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
}
