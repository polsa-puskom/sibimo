<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    public static function enabled(): bool
    {
        return (bool) config('services.whatsapp.enabled', false);
    }

    public static function kirim($nomor, $pesan)
    {
        if (!self::enabled()) {
            return false;
        }

        $apiUrl = self::apiUrl();
        if ($apiUrl === null) {
            return false;
        }

        $nomor = self::formatNomor($nomor);

        try {
            $response = Http::connectTimeout(3)->timeout(8)->withHeaders([
                'x-api-key' => self::apiKey(),
                'Content-Type' => 'application/json',
            ])->post($apiUrl, [
                    'number' => $nomor,
                    'message' => $pesan,
                ]);
        } catch (ConnectionException $exception) {
            Log::warning('WhatsApp API request failed.', [
                'exception' => $exception->getMessage(),
            ]);

            return false;
        }

        if (!$response->successful()) {
            Log::warning('WhatsApp API returned an unsuccessful response.', [
                'status' => $response->status(),
            ]);
        }
        return $response->successful();
    }

    public static function kirimDenganFile($nomor, $pesan, $filePath = null)
    {
        if (!self::enabled()) {
            return false;
        }

        $apiUrl = self::apiUrl();
        if ($apiUrl === null) {
            return false;
        }

        $nomor = self::formatNomor($nomor);

        $request = Http::connectTimeout(3)->timeout(8)->withHeaders([
            'x-api-key' => self::apiKey(),
        ]);

        try {
            if ($filePath && file_exists($filePath)) {
                $response = $request->attach(
                    'file',
                    file_get_contents($filePath),
                    basename($filePath)
                )->post($apiUrl, [
                        'number' => $nomor,
                        'message' => $pesan,
                    ]);
            } else {
                $response = $request->post($apiUrl, [
                    'number' => $nomor,
                    'message' => $pesan,
                ]);
            }
        } catch (ConnectionException $exception) {
            Log::warning('WhatsApp API file request failed.', [
                'exception' => $exception->getMessage(),
            ]);

            return false;
        }

        if (!$response->successful()) {
            Log::warning('WhatsApp API returned an unsuccessful response.', [
                'status' => $response->status(),
            ]);
        }

        return $response->successful();
    }

    private static function apiUrl(): ?string
    {
        $apiUrl = config('services.whatsapp.url');
        if (!is_string($apiUrl) || trim($apiUrl) === '') {
            Log::error('WhatsApp API URL is not configured; notification was not sent.');
            return null;
        }

        return $apiUrl;
    }

    private static function apiKey(): string
    {
        return (string) config('services.whatsapp.key', 'dhimas');
    }

    private static function formatNomor($nomor)
    {
        $nomor = preg_replace('/[^0-9]/', '', $nomor);

        if (substr($nomor, 0, 1) === '0') {
            return '62' . substr($nomor, 1);
        }

        if (substr($nomor, 0, 2) === '62') {
            return $nomor;
        }

        return '62' . $nomor;
    }
}