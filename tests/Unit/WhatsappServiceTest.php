<?php

namespace Tests\Unit;

use App\Services\WhatsappService;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class WhatsappServiceTest extends TestCase
{
    public function test_missing_api_url_returns_failure_without_throwing(): void
    {
        Config::set('services.whatsapp.enabled', true);
        Config::set('services.whatsapp.url', null);
        Log::shouldReceive('error')
            ->once()
            ->with('WhatsApp API URL is not configured; notification was not sent.');

        $this->assertFalse(WhatsappService::kirim('08123456789', 'test'));
    }

    public function test_disabled_notifications_do_not_send_requests(): void
    {
        Config::set('services.whatsapp.enabled', false);
        Config::set('services.whatsapp.url', 'https://whatsapp.example.test/send');
        Http::fake();

        $this->assertFalse(WhatsappService::kirim('08123456789', 'test'));
        $this->assertFalse(WhatsappService::kirimDenganFile('08123456789', 'test'));
        Http::assertNothingSent();
    }
}
