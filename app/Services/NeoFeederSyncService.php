<?php

namespace App\Services;

use App\Models\Auth as AuthModel;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\TahunAkademik;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class NeoFeederSyncService
{
    public function __construct(
        private readonly NeoFeederClient $client,
        private readonly NeoFeederSettings $settings
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function preview(): array
    {
        $data = $this->fetch();
        $students = $this->activeRows($data['mahasiswa'], ['nama_status_mahasiswa', 'status_mahasiswa']);
        $lecturers = $this->activeRows($data['dosen'], ['nama_status_aktif', 'status_aktif', 'status']);

        return [
            'counts' => [
                'tahun_ajaran' => count($data['tahun_ajaran']),
                'prodi' => count($data['prodi']),
                'mahasiswa_total' => count($data['mahasiswa']),
                'mahasiswa_aktif' => count($students),
                'dosen_total' => count($data['dosen']),
                'dosen_aktif' => count($lecturers),
            ],
            'samples' => [
                'tahun_ajaran' => array_map(fn (array $row) => $this->academicYearSummary($row), array_slice($data['tahun_ajaran'], 0, 5)),
                'prodi' => array_map(fn (array $row) => $this->prodiSummary($row), array_slice($data['prodi'], 0, 5)),
                'mahasiswa' => array_map(fn (array $row) => $this->studentSummary($row), array_slice($students, 0, 5)),
                'dosen' => array_map(fn (array $row) => $this->lecturerSummary($row), array_slice($lecturers, 0, 5)),
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function previewCredentialProdi(): array
    {
        $token = $this->client->getToken();

        return $this->client->getAll('GetProdi', $token);
    }

    /**
     * @return array<string, mixed>
     */
    public function previewResource(string $resource, ?int $entryYear = null, ?int $prodiId = null): array
    {
        $token = $this->client->getToken();

        if ($resource === 'tahun-akademik') {
            $rows = $this->client->getAll('GetTahunAjaran', $token);

            return [
                'resource' => $resource,
                'rows' => array_map(fn (array $row): array => [
                    'key' => trim((string) ($row['id_tahun_ajaran'] ?? $row['id'] ?? '')),
                    'name' => trim((string) ($row['nama_tahun_ajaran'] ?? '')),
                    'status' => trim((string) ($row['a_periode_aktif'] ?? $row['status'] ?? '')),
                    'row' => $row,
                ], $rows),
            ];
        }

        if ($resource === 'prodi') {
            $rows = $this->client->getAll('GetAllProdi', $token);

            return [
                'resource' => $resource,
                'rows' => array_map(fn (array $row): array => [
                    'key' => trim((string) ($row['id_prodi'] ?? $row['kode_program_studi'] ?? $row['kode_prodi'] ?? '')),
                    'name' => trim((string) ($row['nama_program_studi'] ?? $row['nama_prodi'] ?? '')),
                    'code' => trim((string) ($row['kode_program_studi'] ?? $row['kode_prodi'] ?? '')),
                    'status' => '-',
                    'row' => $row,
                ], $rows),
            ];
        }

        if ($resource === 'dosen') {
            $rows = $this->activeRows(
                $this->client->getAll('GetListDosen', $token),
                ['nama_status_aktif', 'status_aktif', 'status']
            );

            return [
                'resource' => $resource,
                'rows' => array_map(fn (array $row): array => [
                    'key' => trim((string) ($row['nuptk'] ?? $row['nidn'] ?? $row['id_dosen'] ?? '')),
                    'name' => trim((string) ($row['nama_dosen'] ?? $row['nama'] ?? '')),
                    'code' => trim((string) ($row['nuptk'] ?? $row['nidn'] ?? '')),
                    'status' => trim((string) ($row['nama_status_aktif'] ?? $row['status_aktif'] ?? $row['status'] ?? 'Aktif')),
                    'row' => $row,
                ], $rows),
            ];
        }

        if ($resource === 'mahasiswa') {
            $rows = $this->client->getAll('GetListMahasiswa', $token);

            $allowedRemoteProdiIds = null;
            if ($prodiId !== null) {
                $localProdi = Prodi::query()->find($prodiId);
                $localProdiCode = $localProdi ? $this->normalizeCode($localProdi->kd_prodi) : null;

                if ($localProdiCode !== null) {
                    $credentialRows = $this->client->getAll('GetProdi', $token);
                    $allowedRemoteProdiIds = [];
                    foreach ($credentialRows as $credentialRow) {
                        $rowCode = $this->normalizeCode(
                            $credentialRow['kode_program_studi']
                            ?? $credentialRow['kode_prodi']
                            ?? ''
                        );
                        if ($rowCode === $localProdiCode) {
                            $allowedRemoteProdiIds[] = trim((string) ($credentialRow['id_prodi'] ?? ''));
                        }
                    }
                }
            }

            $rows = array_values(array_filter($rows, function (array $row) use ($entryYear, $allowedRemoteProdiIds): bool {
                if ($entryYear !== null && $this->entryYear($row) !== $entryYear) {
                    return false;
                }

                if ($allowedRemoteProdiIds !== null) {
                    $rowRemoteProdiId = trim((string) ($row['id_prodi'] ?? ''));
                    if (! in_array($rowRemoteProdiId, $allowedRemoteProdiIds, true)) {
                        return false;
                    }
                }

                return true;
            }));

            return [
                'resource' => $resource,
                'entry_year' => $entryYear,
                'rows' => array_map(fn (array $row): array => [
                    'key' => trim((string) ($row['nim'] ?? $row['nipd'] ?? $row['id_mahasiswa'] ?? '')),
                    'name' => trim((string) ($row['nama_mahasiswa'] ?? '')),
                    'code' => trim((string) ($row['nim'] ?? $row['nipd'] ?? '')),
                    'status' => trim((string) ($row['nama_status_mahasiswa'] ?? $row['status_mahasiswa'] ?? 'Aktif')),
                    'entry_year' => $this->entryYear($row),
                    'row' => $row,
                ], $rows),
            ];
        }

        throw new NeoFeederException('Jenis data NEO Feeder tidak didukung.');
    }

    /**
     * @return array<string, mixed>
     */
    public function sync(): array
    {
        set_time_limit(900);
        $data = $this->fetch();
        $students = $this->activeRows($data['mahasiswa'], ['nama_status_mahasiswa', 'status_mahasiswa']);
        $lecturers = $this->activeRows($data['dosen'], ['nama_status_aktif', 'status_aktif', 'status']);

        if (trim((string) $this->settings->get('student_initial_password')) === ''
            || trim((string) $this->settings->get('lecturer_initial_password')) === '') {
            throw new NeoFeederException('Sandi awal akun mahasiswa dan dosen belum dikonfigurasi.');
        }

        $academicYearResults = $this->syncAcademicYears($data['tahun_ajaran']);
        $prodiResults = $this->syncProdi($data['prodi']);
        $studentResults = $this->syncStudents($students, $prodiResults['remote_map'], $prodiResults['local_by_code']);
        $lecturerResults = $this->syncLecturers($lecturers);

        return [
            'tahun_ajaran' => $academicYearResults,
            'prodi' => $prodiResults['counts'],
            'mahasiswa' => $studentResults,
            'dosen' => $lecturerResults,
        ];
    }

    /**
     * @return array<string, int>
     */
    public function syncResource(string $resource): array
    {
        set_time_limit(900);
        $token = $this->client->getToken();

        if ($resource === 'prodi') {
            $prodiRows = $this->client->getAll('GetAllProdi', $token);

            return DB::transaction(fn (): array => $this->syncProdi($prodiRows)['counts']);
        }

        if ($resource === 'mahasiswa') {
            if (trim((string) $this->settings->get('student_initial_password')) === '') {
                throw new NeoFeederException('Sandi awal akun mahasiswa belum dikonfigurasi.');
            }

            $prodiRows = $this->client->getAll('GetAllProdi', $token);
            $studentRows = $this->activeRows(
                $this->client->getAll('GetListMahasiswa', $token),
                ['nama_status_mahasiswa', 'status_mahasiswa']
            );
            [$remoteMap, $localByCode] = $this->studentProdiMaps($prodiRows);

            return DB::transaction(fn (): array => $this->syncStudents($studentRows, $remoteMap, $localByCode));
        }

        if ($resource === 'dosen') {
            if (trim((string) $this->settings->get('lecturer_initial_password')) === '') {
                throw new NeoFeederException('Sandi awal akun dosen belum dikonfigurasi.');
            }

            $lecturerRows = $this->activeRows(
                $this->client->getAll('GetListDosen', $token),
                ['nama_status_aktif', 'status_aktif', 'status']
            );

            return DB::transaction(fn (): array => $this->syncLecturers($lecturerRows));
        }

        throw new NeoFeederException('Jenis sinkronisasi NEO Feeder tidak didukung.');
    }

    /**
     * @param  array<int, string>  $selectedKeys
     * @return array<string, mixed>
     */
    public function importSelected(string $resource, array $selectedKeys): array
    {
        $selectedKeys = array_values(array_unique(array_filter($selectedKeys)));
        $token = $this->client->getToken();

        if ($resource === 'tahun-akademik') {
            $rows = array_values(array_filter(
                $this->client->getAll('GetTahunAjaran', $token),
                fn (array $row): bool => in_array(
                    trim((string) ($row['id_tahun_ajaran'] ?? $row['id'] ?? '')),
                    $selectedKeys,
                    true
                )
            ));

            return DB::transaction(fn (): array => $this->syncAcademicYears($rows));
        }

        if ($resource === 'prodi') {
            $rows = array_values(array_filter(
                $this->client->getAll('GetAllProdi', $token),
                fn (array $row): bool => in_array(
                    trim((string) ($row['id_prodi'] ?? $row['kode_program_studi'] ?? $row['kode_prodi'] ?? '')),
                    $selectedKeys,
                    true
                )
            ));

            return DB::transaction(fn (): array => $this->syncProdi($rows)['counts']);
        }

        if ($resource === 'mahasiswa') {
            $prodiRows = $this->client->getAll('GetAllProdi', $token);
            $rows = array_values(array_filter(
                $this->client->getAll('GetListMahasiswa', $token),
                fn (array $row): bool => in_array(
                    trim((string) ($row['nim'] ?? $row['nipd'] ?? $row['id_mahasiswa'] ?? '')),
                    $selectedKeys,
                    true
                )
            ));

            [$remoteMap, $localByCode] = $this->studentProdiMaps($prodiRows);

            return DB::transaction(fn (): array => $this->syncStudents($rows, $remoteMap, $localByCode));
        }

        if ($resource === 'dosen') {
            $rows = array_values(array_filter(
                $this->activeRows(
                    $this->client->getAll('GetListDosen', $token),
                    ['nama_status_aktif', 'status_aktif', 'status']
                ),
                fn (array $row): bool => in_array(
                    trim((string) ($row['nuptk'] ?? $row['nidn'] ?? $row['id_dosen'] ?? '')),
                    $selectedKeys,
                    true
                )
            ));

            return DB::transaction(fn (): array => $this->syncLecturers($rows));
        }

        throw new NeoFeederException('Jenis data NEO Feeder tidak didukung.');
    }

    /**
     * @return array{mahasiswa: array<int, array<string, mixed>>, dosen: array<int, array<string, mixed>>, prodi: array<int, array<string, mixed>>, tahun_ajaran: array<int, array<string, mixed>>}
     */
    private function fetch(): array
    {
        $token = $this->client->getToken();

        return [
            'tahun_ajaran' => $this->client->getAll('GetTahunAjaran', $token),
            'prodi' => $this->client->getAll('GetAllProdi', $token),
            'mahasiswa' => $this->client->getAll('GetListMahasiswa', $token),
            'dosen' => $this->client->getAll('GetListDosen', $token),
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @return array<string, int>
     */
    private function syncAcademicYears(array $rows): array
    {
        $counts = ['created' => 0, 'updated' => 0, 'skipped' => 0];
        $feederActivePeriods = [];

        foreach ($rows as $row) {
            $feederId = trim((string) ($row['id_tahun_ajaran'] ?? ''));
            if ($feederId === '') {
                $counts['skipped']++;

                continue;
            }

            $feederActive = $this->isFeederActive($row['a_periode_aktif'] ?? $row['status'] ?? false);
            $period = TahunAkademik::where('id_feeder', $feederId)->first();
            if (! $period) {
                $period = TahunAkademik::create([
                    'id_feeder' => $feederId,
                    'nama_tahun_ajaran' => trim((string) ($row['nama_tahun_ajaran'] ?? '')),
                    'feeder_aktif' => $feederActive,
                    'aktif' => false,
                ]);
                $counts['created']++;
            } else {
                $period->update([
                    'nama_tahun_ajaran' => trim((string) ($row['nama_tahun_ajaran'] ?? '')),
                    'feeder_aktif' => $feederActive,
                ]);
                $counts['updated']++;
            }

            if ($feederActive) {
                $feederActivePeriods[] = $period;
            }
        }

        if (! TahunAkademik::where('aktif', true)->exists() && $feederActivePeriods !== []) {
            $feederActivePeriods[0]->update(['aktif' => true]);
        }

        return $counts;
    }

    private function isFeederActive(mixed $value): bool
    {
        return in_array(strtoupper(trim((string) $value)), ['1', 'Y', 'YA', 'AKTIF', 'ACTIVE', 'A'], true);
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @param  array<int, string>  $statusFields
     * @return array<int, array<string, mixed>>
     */
    private function activeRows(array $rows, array $statusFields): array
    {
        $activeStatuses = array_map(
            static fn ($value): string => strtoupper(trim((string) $value)),
            (array) $this->settings->get('active_status_values', ['AKTIF', 'ACTIVE', 'A'])
        );

        return array_values(array_filter($rows, function (array $row) use ($statusFields, $activeStatuses): bool {
            foreach ($statusFields as $field) {
                if (isset($row[$field]) && trim((string) $row[$field]) !== '') {
                    return in_array(strtoupper(trim((string) $row[$field])), $activeStatuses, true);
                }
            }

            return false;
        }));
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @return array{counts: array<string, int>, remote_map: array<string, int>, local_by_code: array<string, int>}
     */
    private function syncProdi(array $rows): array
    {
        $counts = ['created' => 0, 'updated' => 0, 'skipped' => 0];
        $remoteMap = [];
        $localByCode = [];
        $localRows = Prodi::all();
        $byCode = [];
        $byName = [];

        foreach ($localRows as $local) {
            $byCode[$this->normalizeCode($local->kd_prodi)] = $local;
            $byName[$this->normalizeName($local->nama_prodi)] = $local;
        }

        foreach ($rows as $row) {
            $code = $this->normalizeCode($row['kode_program_studi'] ?? $row['kode_prodi'] ?? '');
            $name = $this->normalizeName($row['nama_program_studi'] ?? $row['nama_prodi'] ?? '');
            if ($code === '' || $name === '') {
                $counts['skipped']++;

                continue;
            }

            $local = $byCode[$code] ?? null;
            if (! $local) {
                $nameOwner = $byName[$name] ?? null;
                if ($nameOwner) {
                    $counts['skipped']++;

                    continue;
                }

                $local = Prodi::create(['kd_prodi' => $code, 'nama_prodi' => $name]);
                $byCode[$code] = $local;
                $byName[$name] = $local;
                $counts['created']++;
            } elseif ($this->normalizeName($local->nama_prodi) !== $name) {
                $nameOwner = $byName[$name] ?? null;
                if (! $nameOwner || (int) $nameOwner->id_prodi === (int) $local->id_prodi) {
                    unset($byName[$this->normalizeName($local->nama_prodi)]);
                    $local->update(['nama_prodi' => $name]);
                    $byName[$name] = $local;
                    $counts['updated']++;
                }
            }

            $localByCode[$code] = (int) $local->id_prodi;
            $remoteId = trim((string) ($row['id_prodi'] ?? ''));
            if ($remoteId !== '') {
                $remoteMap[$remoteId] = (int) $local->id_prodi;
            }
        }

        return [
            'counts' => $counts,
            'remote_map' => $remoteMap,
            'local_by_code' => $localByCode,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @param  array<string, int>  $remoteProdiMap
     * @param  array<string, int>  $localProdiMap
     * @return array<string, int>
     */
    private function syncStudents(array $rows, array $remoteProdiMap, array $localProdiMap): array
    {
        $counts = ['created' => 0, 'updated' => 0, 'accounts_created' => 0, 'skipped' => 0];

        foreach ($rows as $row) {
            $nim = trim((string) ($row['nim'] ?? ''));
            $name = trim((string) ($row['nama_mahasiswa'] ?? ''));
            $remoteProdiId = trim((string) ($row['id_prodi'] ?? ''));
            $code = $this->normalizeCode(
                $row['kode_program_studi']
                ?? $row['kode_prodi']
                ?? ''
            );
            $localProdiId = $remoteProdiMap[$remoteProdiId] ?? ($localProdiMap[$code] ?? null);

            if ($nim === '' || $name === '' || ! $localProdiId) {
                $counts['skipped']++;

                continue;
            }

            $student = Mahasiswa::where('nim', $nim)->first();
            $isNew = ! $student;
            $attributes = [
                'nama_mahasiswa' => $name,
                'id_prodi' => $localProdiId,
            ];

            $year = $this->entryYear($row);
            if ($year !== null) {
                $attributes['tahun_masuk'] = $year;
            }

            $phone = $this->firstValue($row, ['nomor_telepon', 'no_telepon', 'telepon']);
            if ($phone !== null) {
                $attributes['no_telepon'] = $phone;
            }

            $email = $this->firstValue($row, ['email']);
            if ($email !== null && ! $this->emailInUse(Mahasiswa::class, $email, 'id_mahasiswa', $student?->id_mahasiswa)) {
                $attributes['email'] = $email;
            }

            if ($isNew) {
                $student = Mahasiswa::create(['nim' => $nim] + $attributes);
                $counts['created']++;
            } else {
                $student->update($attributes);
                $counts['updated']++;
            }

            if (! AuthModel::where('id_mahasiswa', $student->id_mahasiswa)->exists()) {
                AuthModel::create([
                    'id_mahasiswa' => $student->id_mahasiswa,
                    'password' => Hash::make((string) $this->settings->get('student_initial_password')),
                    'role' => 'mahasiswa',
                ]);
                $counts['accounts_created']++;
            }
        }

        return $counts;
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @return array<string, int>
     */
    private function syncLecturers(array $rows): array
    {
        $counts = ['created' => 0, 'updated' => 0, 'accounts_created' => 0, 'without_email' => 0, 'skipped' => 0];

        foreach ($rows as $row) {
            $nuptk = trim((string) ($row['nuptk'] ?? ''));
            $name = trim((string) ($row['nama_dosen'] ?? $row['nama'] ?? ''));
            if ($nuptk === '' || $name === '') {
                $counts['skipped']++;

                continue;
            }

            $lecturer = Dosen::where('nuptk', $nuptk)->first();
            $isNew = ! $lecturer;
            $attributes = ['nama' => $name];

            $phone = $this->firstValue($row, ['no_telepon', 'nomor_telepon', 'telepon']);
            if ($phone !== null) {
                $attributes['no_telepon'] = $phone;
            }

            $email = $this->firstValue($row, ['email']);
            if ($email !== null && ! $this->emailInUse(Dosen::class, $email, 'id_dosen', $lecturer?->id_dosen)) {
                $attributes['email'] = $email;
            }

            if ($isNew) {
                $lecturer = Dosen::create(['nuptk' => $nuptk] + $attributes);
                $counts['created']++;
            } else {
                $lecturer->update($attributes);
                $counts['updated']++;
            }

            if (blank($lecturer->email)) {
                $counts['without_email']++;

                continue;
            }

            if (! AuthModel::where('id_dosen', $lecturer->id_dosen)->exists()) {
                AuthModel::create([
                    'id_dosen' => $lecturer->id_dosen,
                    'password' => Hash::make((string) $this->settings->get('lecturer_initial_password')),
                ]);
                $counts['accounts_created']++;
            }
        }

        return $counts;
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @return array{0: array<string, int>, 1: array<string, int>}
     */
    private function studentProdiMaps(array $rows): array
    {
        $localByCode = [];
        foreach (Prodi::all() as $local) {
            $localByCode[$this->normalizeCode($local->kd_prodi)] = (int) $local->id_prodi;
        }

        $remoteMap = [];
        foreach ($rows as $row) {
            $code = $this->normalizeCode($row['kode_program_studi'] ?? $row['kode_prodi'] ?? '');
            $remoteId = trim((string) ($row['id_prodi'] ?? ''));
            if ($code !== '' && $remoteId !== '' && isset($localByCode[$code])) {
                $remoteMap[$remoteId] = $localByCode[$code];
            }
        }

        return [$remoteMap, $localByCode];
    }

    /**
     * @param  array<string, mixed>  $row
     */
    private function entryYear(array $row): ?int
    {
        foreach ([
            'angkatan',
            'tahun_angkatan',
            'angkatan_masuk',
            'tahun_masuk',
        ] as $field) {
            $value = trim((string) ($row[$field] ?? ''));
            if (preg_match('/^(\d{4})/', $value, $matches)) {
                return (int) $matches[1];
            }
        }

        $period = trim((string) ($row['id_periode_masuk'] ?? $row['periode_masuk'] ?? ''));
        if (preg_match('/^(\d{4})/', $period, $matches)) {
            return (int) $matches[1];
        }

        $nim = trim((string) ($row['nim'] ?? $row['nipd'] ?? ''));
        if (preg_match('/^\d{2}(\d{2})/', $nim, $matches)) {
            $prefix = (int) $matches[1];
            $prefixYear = $prefix >= 70 ? 1900 + $prefix : 2000 + $prefix;

            return $prefixYear;
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $row
     * @param  array<int, string>  $fields
     */
    private function firstValue(array $row, array $fields): ?string
    {
        foreach ($fields as $field) {
            $value = trim((string) ($row[$field] ?? ''));
            if ($value !== '') {
                return $value;
            }
        }

        return null;
    }

    /**
     * @param  class-string<Mahasiswa|Dosen>  $model
     */
    private function emailInUse(string $model, string $email, string $key, ?int $exceptId): bool
    {
        $query = $model::where('email', $email);
        if ($exceptId !== null) {
            $query->where($key, '<>', $exceptId);
        }

        return $query->exists();
    }

    private function normalizeCode(mixed $value): string
    {
        return strtoupper(trim((string) $value));
    }

    private function normalizeName(mixed $value): string
    {
        return strtoupper(trim((string) $value));
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, string>
     */
    private function prodiSummary(array $row): array
    {
        return [
            'kode' => (string) ($row['kode_program_studi'] ?? $row['kode_prodi'] ?? '-'),
            'nama' => (string) ($row['nama_program_studi'] ?? $row['nama_prodi'] ?? '-'),
        ];
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, string>
     */
    private function studentSummary(array $row): array
    {
        return [
            'identitas' => (string) ($row['nim'] ?? '-'),
            'nama' => (string) ($row['nama_mahasiswa'] ?? '-'),
            'prodi' => (string) ($row['nama_program_studi'] ?? '-'),
            'status' => (string) ($row['nama_status_mahasiswa'] ?? $row['status_mahasiswa'] ?? '-'),
        ];
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, string>
     */
    private function lecturerSummary(array $row): array
    {
        return [
            'identitas' => (string) ($row['nuptk'] ?? '-'),
            'nama' => (string) ($row['nama_dosen'] ?? $row['nama'] ?? '-'),
            'email' => (string) ($row['email'] ?? '-'),
            'status' => (string) ($row['nama_status_aktif'] ?? $row['status_aktif'] ?? $row['status'] ?? '-'),
        ];
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, string>
     */
    private function academicYearSummary(array $row): array
    {
        return [
            'tahun_ajaran' => (string) ($row['nama_tahun_ajaran'] ?? $row['id_tahun_ajaran'] ?? '-'),
            'status' => $this->isFeederActive($row['a_periode_aktif'] ?? $row['status'] ?? false) ? 'Aktif' : 'Tidak Aktif',
        ];
    }
}
