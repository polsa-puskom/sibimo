<?php

namespace App\Services;

use App\Models\NeoFeederSetting;

class NeoFeederSettings
{
    private ?array $resolved = null;

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        if ($this->resolved !== null) {
            return $this->resolved;
        }

        $settings = config('services.neo_feeder', []);
        $stored = NeoFeederSetting::query()->find(1);

        if (! $stored) {
            $settings['active'] = true;

            return $this->resolved = $settings;
        }

        foreach (['url', 'timeout', 'page_size', 'allow_insecure_http', 'active'] as $key) {
            if ($stored->getAttribute($key) !== null) {
                $settings[$key] = $stored->getAttribute($key);
            }
        }

        foreach (['username', 'password'] as $key) {
            if (filled($stored->getAttribute($key))) {
                $settings[$key] = $stored->getAttribute($key);
            }
        }

        return $this->resolved = $settings;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->all()[$key] ?? $default;
    }

    public function canConnect(): bool
    {
        $settings = $this->all();
        $scheme = strtolower((string) parse_url((string) ($settings['url'] ?? ''), PHP_URL_SCHEME));

        return ($settings['active'] ?? false)
            && filled($settings['url'] ?? null)
            && filled($settings['username'] ?? null)
            && filled($settings['password'] ?? null)
            && in_array($scheme, ['http', 'https'], true)
            && ($scheme !== 'http' || ($settings['allow_insecure_http'] ?? false));
    }
}
