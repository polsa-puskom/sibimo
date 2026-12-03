<?php

namespace Tests\Unit;

use App\Services\PerpusWebhookService;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class PerpusWebhookServiceTest extends TestCase
{
    public function test_it_sends_the_notification_contract_with_bearer_auth(): void
    {
        Config::set('services.perpus_webhook.url', 'https://perpus.example.test/webhook');
        Config::set('services.perpus_webhook.token', 'test-token');
        Http::fake(['*' => Http::response(['accepted' => true], 202)]);

        $sent = PerpusWebhookService::send(
            '20260001',
            'Bimbingan baru',
            'Ada bimbingan baru untuk ditinjau.',
            'bimbingan.ta.submitted',
            'https://sibimo.example.test/dospem/bimbingan-ta',
            ['bimbingan_id' => 17]
        );

        $this->assertTrue($sent);
        Http::assertSent(function ($request): bool {
            $data = $request->data();

            return $request->url() === 'https://perpus.example.test/webhook'
                && $request->hasHeader('Authorization', 'Bearer test-token')
                && array_keys($data) === [
                    'user_identifier',
                    'title',
                    'body',
                    'type',
                    'url',
                    'metadata',
                    'username',
                    'timestamp',
                ]
                && $data['user_identifier'] === '20260001'
                && $data['username'] === '20260001'
                && $data['metadata'] === ['bimbingan_id' => 17]
                && is_string($data['timestamp']);
        });
    }

    public function test_it_refuses_http_endpoints(): void
    {
        Config::set('services.perpus_webhook.url', 'http://perpus.example.test/webhook');
        Config::set('services.perpus_webhook.token', 'test-token');
        Http::fake();
        Log::shouldReceive('error')
            ->once()
            ->with('Perpustakaan webhook must use HTTPS; notification was not sent.', [
                'type' => 'pengajuan.ta.submitted',
            ]);

        $sent = PerpusWebhookService::send(
            '20260001',
            'Pengajuan TA',
            'Pengajuan menunggu review.',
            'pengajuan.ta.submitted',
            null
        );

        $this->assertFalse($sent);
        Http::assertNothingSent();
    }
}
