<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PerpusWebhookService
{
    /**
     * Send a mobile notification through the Perpustakaan backend.
     *
     * @param  array<string, mixed>  $metadata
     */
    public static function send(
        string $userIdentifier,
        string $title,
        string $body,
        string $type,
        ?string $url,
        array $metadata = []
    ): bool {
        $endpoint = trim((string) config('services.perpus_webhook.url'));
        $token = trim((string) config('services.perpus_webhook.token'));
        $scheme = strtolower((string) parse_url($endpoint, PHP_URL_SCHEME));

        if ($endpoint === '' || $token === '') {
            Log::warning('Perpustakaan webhook is not configured; notification was not sent.', [
                'type' => $type,
            ]);

            return false;
        }

        if ($scheme !== 'https') {
            Log::error('Perpustakaan webhook must use HTTPS; notification was not sent.', [
                'type' => $type,
            ]);

            return false;
        }

        $payload = [
            'user_identifier' => $userIdentifier,
            'title' => $title,
            'body' => $body,
            'type' => $type,
            'url' => $url,
            'metadata' => $metadata,
            'username' => $userIdentifier,
            'timestamp' => now()->toIso8601String(),
        ];

        try {
            $response = Http::acceptJson()
                ->asJson()
                ->withToken($token)
                ->connectTimeout(3)
                ->timeout(max(1, (int) config('services.perpus_webhook.timeout', 8)))
                ->post($endpoint, $payload);
        } catch (ConnectionException $exception) {
            Log::warning('Perpustakaan webhook connection failed.', [
                'type' => $type,
                'exception' => $exception->getMessage(),
            ]);

            return false;
        }

        if (! $response->successful()) {
            Log::warning('Perpustakaan webhook returned an unsuccessful response.', [
                'type' => $type,
                'status' => $response->status(),
            ]);

            return false;
        }

        return true;
    }
}
