<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PerpusWebhookController extends Controller
{
    public function index(): View
    {
        $admin = Auth::user()->admin;
        $endpoint = trim((string) config('services.perpus_webhook.url'));
        $tokenConfigured = filled(config('services.perpus_webhook.token'));
        $isHttps = strtolower((string) parse_url($endpoint, PHP_URL_SCHEME)) === 'https';
        $issues = [];

        if ($endpoint === '') {
            $issues[] = 'URL webhook belum diatur.';
        }
        if (! $tokenConfigured) {
            $issues[] = 'Bearer token belum diatur.';
        }
        if ($endpoint !== '' && ! $isHttps) {
            $issues[] = 'URL webhook harus menggunakan HTTPS.';
        }

        return view('content.admin.perpus-webhook.index', [
            'roleAdmin' => 'Admin',
            'name' => $admin->name,
            'adminLogin' => $admin,
            'endpoint' => $this->displayEndpoint($endpoint),
            'configured' => $issues === [],
            'issues' => $issues,
            'tokenConfigured' => $tokenConfigured,
            'timeout' => max(1, (int) config('services.perpus_webhook.timeout', 8)),
            'payloadFields' => [
                'user_identifier',
                'title',
                'body',
                'type',
                'url',
                'metadata',
                'username',
                'timestamp',
            ],
            'eventTypes' => [
                'pengajuan.ta.submitted',
                'pengajuan.ta.approved',
                'pengajuan.ta.rejected',
                'pengajuan.pkl.submitted',
                'pengajuan.pkl.approved',
                'pengajuan.pkl.rejected',
                'bimbingan.ta.submitted',
                'bimbingan.ta.reviewed',
                'bimbingan.pkl.submitted',
                'bimbingan.pkl.reviewed',
                'sidang.scheduled',
            ],
        ]);
    }

    private function displayEndpoint(string $endpoint): string
    {
        if ($endpoint === '') {
            return 'Belum dikonfigurasi';
        }

        $parts = parse_url($endpoint);
        if (! is_array($parts) || ! isset($parts['host'])) {
            return 'URL tidak valid';
        }

        $host = (string) $parts['host'];
        if (str_contains($host, ':') && ! str_starts_with($host, '[')) {
            $host = '['.$host.']';
        }

        $display = '';
        if (isset($parts['scheme'])) {
            $display .= strtolower($parts['scheme']).'://';
        }
        $display .= $host;
        if (isset($parts['port'])) {
            $display .= ':'.$parts['port'];
        }
        $display .= $parts['path'] ?? '';

        if (! empty($parts['query'])) {
            $display .= '?[disembunyikan]';
        }

        return $display;
    }
}
