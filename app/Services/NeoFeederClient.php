<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class NeoFeederClient
{
    public function __construct(private readonly NeoFeederSettings $settings) {}

    public function getToken(): string
    {
        $settings = $this->settings->all();
        if (! ($settings['active'] ?? true)) {
            throw new NeoFeederException('Integrasi NEO Feeder sedang dinonaktifkan oleh Admin.');
        }

        $username = (string) ($settings['username'] ?? '');
        $password = (string) ($settings['password'] ?? '');

        if ($username === '' || $password === '') {
            throw new NeoFeederException('Username dan password API NEO Feeder belum dikonfigurasi di server.');
        }

        $response = $this->request([
            'act' => 'GetToken',
            'username' => $username,
            'password' => $password,
        ]);

        $data = $response['data'] ?? null;
        $token = is_array($data)
            ? ($data['token'] ?? $data[0]['token'] ?? null)
            : $data;

        if (! is_string($token) || trim($token) === '') {
            throw new NeoFeederException('NEO Feeder tidak mengembalikan token yang valid.');
        }

        return $token;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAll(string $action, string $token): array
    {
        if (! in_array($action, ['GetListMahasiswa', 'GetListDosen', 'GetAllProdi', 'GetProdi', 'GetTahunAjaran'], true)) {
            throw new NeoFeederException('Operasi NEO Feeder tidak didukung.');
        }

        $pageSize = max(1, (int) $this->settings->get('page_size', 500));
        $records = [];

        for ($offset = 0; ; $offset += $pageSize) {
            $response = $this->request([
                'act' => $action,
                'token' => $token,
                'filter' => '',
                'order' => '',
                'limit' => $pageSize,
                'offset' => $offset,
            ]);

            $page = $response['data'] ?? null;
            if (! is_array($page)) {
                throw new NeoFeederException("Respons {$action} dari NEO Feeder tidak memiliki data yang valid.");
            }

            if (
                isset($page['id'])
                || isset($page['nim'])
                || isset($page['nuptk'])
                || isset($page['id_prodi'])
                || isset($page['id_dosen'])
                || isset($page['id_mahasiswa'])
                || isset($page['id_tahun_ajaran'])
            ) {
                $page = [$page];
            }

            $page = array_values(array_filter($page, 'is_array'));
            if ($page === []) {
                break;
            }

            $records = array_merge($records, $page);
            if (count($records) > 100000) {
                throw new NeoFeederException("Jumlah data {$action} melebihi batas aman 100.000 baris.");
            }

            if (count($page) < $pageSize) {
                break;
            }
        }

        return $records;
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function request(array $payload): array
    {
        $settings = $this->settings->all();
        $url = trim((string) ($settings['url'] ?? ''));
        if ($url === '') {
            throw new NeoFeederException('Alamat API NEO Feeder belum dikonfigurasi di server.');
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if (! in_array($scheme, ['http', 'https'], true)) {
            throw new NeoFeederException('Alamat API NEO Feeder harus menggunakan HTTP atau HTTPS.');
        }
        if ($scheme === 'http' && ! ($settings['allow_insecure_http'] ?? false)) {
            throw new NeoFeederException('Koneksi HTTP tanpa enkripsi ke NEO Feeder diblokir. Aktifkan opsi izinkan HTTP hanya jika Anda memahami risikonya.');
        }

        try {
            $response = Http::acceptJson()
                ->asJson()
                ->connectTimeout(10)
                ->timeout(max(60, (int) ($settings['timeout'] ?? 900)))
                ->post($url, $payload);
        } catch (ConnectionException $exception) {
            throw new NeoFeederException('Tidak dapat terhubung ke NEO Feeder. Periksa alamat dan konektivitas server.', 0, $exception);
        }

        if (! $response->successful()) {
            throw new NeoFeederException('Permintaan ke NEO Feeder gagal dengan HTTP '.$response->status().'.');
        }

        $body = $response->json();
        if (! is_array($body)) {
            throw new NeoFeederException('Respons NEO Feeder bukan JSON yang valid.');
        }

        if (! array_key_exists('error_code', $body) || (string) $body['error_code'] !== '0') {
            $description = trim(strip_tags((string) ($body['error_desc'] ?? '')));
            $message = 'NEO Feeder menolak operasi '.($payload['act'] ?? 'API').'.';
            if ($description !== '') {
                $message .= ' '.mb_substr($description, 0, 250);
            }

            throw new NeoFeederException($message);
        }

        return $body;
    }
}
