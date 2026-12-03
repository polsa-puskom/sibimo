<?php

namespace Tests\Feature;

use App\Models\Auth as AuthModel;
use App\Models\Mahasiswa;
use App\Models\NeoFeederSetting;
use App\Models\Prodi;
use App\Models\TahunAkademik;
use App\Services\NeoFeederClient;
use App\Services\NeoFeederException;
use App\Services\NeoFeederSyncService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class NeoFeederIntegrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.foreign_key_constraints' => false,
            'services.neo_feeder.url' => 'https://feeder.example.test/ws/live2.php',
            'services.neo_feeder.username' => 'test-user',
            'services.neo_feeder.password' => 'test-password',
            'services.neo_feeder.allow_insecure_http' => false,
            'services.neo_feeder.timeout' => 5,
            'services.neo_feeder.page_size' => 500,
            'services.neo_feeder.active_status_values' => ['AKTIF', 'ACTIVE', 'A'],
            'services.neo_feeder.student_initial_password' => 'mahasiswa123',
            'services.neo_feeder.lecturer_initial_password' => 'dosen123',
        ]);
        DB::purge('sqlite');

        Schema::create('prodi', function (Blueprint $table) {
            $table->id('id_prodi');
            $table->string('nama_prodi')->unique();
            $table->string('kd_prodi')->unique();
            $table->timestamps();
        });

        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->id('id_mahasiswa');
            $table->string('nim')->unique();
            $table->string('nama_mahasiswa');
            $table->unsignedBigInteger('id_prodi')->nullable();
            $table->year('tahun_masuk')->nullable();
            $table->string('email')->nullable()->unique();
            $table->string('no_telepon')->nullable();
        });

        Schema::create('dosen', function (Blueprint $table) {
            $table->id('id_dosen');
            $table->string('nuptk')->nullable()->unique();
            $table->string('nama');
            $table->string('email')->nullable()->unique();
            $table->string('no_telepon')->nullable();
        });

        Schema::create('auth', function (Blueprint $table) {
            $table->id('id_auth');
            $table->unsignedBigInteger('id_admin')->nullable();
            $table->unsignedBigInteger('id_mahasiswa')->nullable();
            $table->unsignedBigInteger('id_dosen')->nullable();
            $table->string('password');
            $table->string('role')->nullable();
        });

        Schema::create('admin', function (Blueprint $table) {
            $table->id('id_admin');
            $table->string('name');
        });

        Schema::create('tahun_akademik', function (Blueprint $table) {
            $table->id('id_tahun_akademik');
            $table->string('id_feeder')->unique();
            $table->string('nama_tahun_ajaran')->nullable();
            $table->boolean('feeder_aktif')->default(false);
            $table->boolean('aktif')->default(false);
            $table->timestamps();
        });

        Schema::create('neo_feeder_settings', function (Blueprint $table) {
            $table->id();
            $table->text('url')->nullable();
            $table->text('username')->nullable();
            $table->text('password')->nullable();
            $table->unsignedSmallInteger('timeout')->default(60);
            $table->unsignedSmallInteger('page_size')->default(500);
            $table->boolean('allow_insecure_http')->default(false);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function test_preview_filters_active_people_without_writing_local_data(): void
    {
        $this->fakeFeeder();

        $preview = app(NeoFeederSyncService::class)->preview();

        $this->assertSame(1, $preview['counts']['mahasiswa_aktif']);
        $this->assertSame(1, $preview['counts']['dosen_aktif']);
        $this->assertSame(1, $preview['counts']['tahun_ajaran']);
        $this->assertSame(0, Mahasiswa::count());
        $this->assertSame(0, TahunAkademik::count());
    }

    public function test_sync_creates_active_period_master_data_and_accounts_without_assigning_dosen_roles(): void
    {
        $this->fakeFeeder();

        $result = app(NeoFeederSyncService::class)->sync();

        $student = Mahasiswa::where('nim', '20240001')->firstOrFail();
        $studentAuth = AuthModel::where('id_mahasiswa', $student->id_mahasiswa)->firstOrFail();
        $lecturerAuth = AuthModel::whereNotNull('id_dosen')->firstOrFail();
        $period = TahunAkademik::where('id_feeder', '2024')->firstOrFail();

        $this->assertSame(1, $result['mahasiswa']['created']);
        $this->assertSame(1, $result['mahasiswa']['accounts_created']);
        $this->assertSame(1, $result['dosen']['created']);
        $this->assertSame(1, $result['dosen']['accounts_created']);
        $this->assertSame(1, $result['prodi']['created']);
        $this->assertSame(2024, (int) $student->tahun_masuk);
        $this->assertSame('TEKNIK INFORMATIKA', $student->prodi->nama_prodi);
        $this->assertTrue(Hash::check('mahasiswa123', $studentAuth->password));
        $this->assertTrue(Hash::check('dosen123', $lecturerAuth->password));
        $this->assertTrue($period->feeder_aktif);
        $this->assertTrue($period->aktif);
        $this->assertDatabaseMissing('mahasiswa', ['nim' => '20240002']);
        $this->assertDatabaseHas('auth', ['id_dosen' => $lecturerAuth->id_dosen, 'role' => null]);
    }

    public function test_repeated_sync_updates_existing_records_without_duplicate_accounts_or_password_resets(): void
    {
        $this->fakeFeeder();
        $service = app(NeoFeederSyncService::class);
        $service->sync();

        $student = Mahasiswa::where('nim', '20240001')->firstOrFail();
        DB::table('auth')
            ->where('id_mahasiswa', $student->id_mahasiswa)
            ->update(['password' => Hash::make('chosen-password')]);

        $result = $service->sync();

        $this->assertSame(1, Mahasiswa::where('nim', '20240001')->count());
        $this->assertSame(1, DB::table('dosen')->where('nuptk', '1234567890123456')->count());
        $this->assertSame(1, DB::table('auth')->where('id_mahasiswa', $student->id_mahasiswa)->count());
        $this->assertSame(1, DB::table('auth')->whereNotNull('id_dosen')->count());
        $this->assertSame(0, $result['mahasiswa']['accounts_created']);
        $this->assertTrue(Hash::check(
            'chosen-password',
            DB::table('auth')->where('id_mahasiswa', $student->id_mahasiswa)->value('password')
        ));
    }

    public function test_admin_can_switch_the_single_active_academic_period(): void
    {
        $first = TahunAkademik::create([
            'id_feeder' => '2024',
            'nama_tahun_ajaran' => '2024/2025',
            'aktif' => true,
        ]);
        $second = TahunAkademik::create([
            'id_feeder' => '2025',
            'nama_tahun_ajaran' => '2025/2026',
            'aktif' => false,
        ]);
        $adminAuth = AuthModel::create(['role' => 'admin', 'password' => 'hashed']);

        $this->actingAs($adminAuth)
            ->put(route('admin.neo-feeder.period.activate', $second->id_tahun_akademik))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertFalse($first->fresh()->aktif);
        $this->assertTrue($second->fresh()->aktif);
        $this->assertSame(1, TahunAkademik::where('aktif', true)->count());
    }

    public function test_admin_can_open_the_neo_feeder_menu(): void
    {
        $adminId = DB::table('admin')->insertGetId(['name' => 'Admin Test']);
        $adminAuth = AuthModel::create([
            'id_admin' => $adminId,
            'role' => 'admin',
            'password' => 'hashed',
        ]);

        $this->actingAs($adminAuth)
            ->get(route('admin.neo-feeder.index'))
            ->assertOk()
            ->assertSee('GET NEO Feeder')
            ->assertSee('Tahun Akademik');

        $this->get(route('admin.neo-feeder.configuration'))
            ->assertOk()
            ->assertSee('Konfigurasi API NEO Feeder')
            ->assertSee('Izinkan koneksi HTTP tanpa enkripsi');
    }

    public function test_admin_can_save_encrypted_api_settings_without_rendering_secrets(): void
    {
        $adminId = DB::table('admin')->insertGetId(['name' => 'Admin Test']);
        $adminAuth = AuthModel::create([
            'id_admin' => $adminId,
            'role' => 'admin',
            'password' => 'hashed',
        ]);

        $this->actingAs($adminAuth)
            ->put(route('admin.neo-feeder.configuration.update'), [
                'url' => 'https://custom-feeder.example.test/ws/live2.php',
                'username' => 'custom-user',
                'password' => 'custom-secret',
                'timeout' => 45,
                'page_size' => 250,
                'allow_insecure_http' => '1',
                'active' => '1',
            ])
            ->assertRedirect(route('admin.neo-feeder.configuration'))
            ->assertSessionHas('success');

        $stored = DB::table('neo_feeder_settings')->where('id', 1)->first();
        $this->assertNotSame('custom-user', $stored->username);
        $this->assertNotSame('custom-secret', $stored->password);
        $this->assertTrue((bool) $stored->allow_insecure_http);
        $this->assertSame('custom-user', NeoFeederSetting::findOrFail(1)->username);
        $this->assertSame('custom-secret', NeoFeederSetting::findOrFail(1)->password);

        $this->get(route('admin.neo-feeder.configuration'))
            ->assertOk()
            ->assertSee('Username sudah tersimpan')
            ->assertDontSee('custom-secret');

        $this->put(route('admin.neo-feeder.configuration.update'), [
            'url' => 'https://updated-feeder.example.test/ws/live2.php',
            'username' => '',
            'password' => '',
            'timeout' => 30,
            'page_size' => 100,
            'active' => '1',
        ])->assertSessionHas('success');

        $this->assertSame('custom-user', NeoFeederSetting::findOrFail(1)->username);
        $this->assertSame('custom-secret', NeoFeederSetting::findOrFail(1)->password);
        $this->assertSame('https://updated-feeder.example.test/ws/live2.php', NeoFeederSetting::findOrFail(1)->url);
    }

    public function test_student_resource_sync_does_not_create_prodi_or_other_resource_records(): void
    {
        $this->fakeFeeder();
        Prodi::create(['kd_prodi' => 'TI', 'nama_prodi' => 'Teknik Informatika']);

        $result = app(NeoFeederSyncService::class)->syncResource('mahasiswa');

        $this->assertSame(1, $result['created']);
        $this->assertSame(1, Prodi::count());
        $this->assertSame(0, TahunAkademik::count());
        $this->assertSame(0, DB::table('dosen')->count());
        Http::assertNotSent(fn ($request) => in_array($request['act'] ?? '', ['GetTahunAjaran', 'GetListDosen'], true));
    }

    public function test_prodi_resource_sync_only_updates_program_studies(): void
    {
        $this->fakeFeeder();

        $result = app(NeoFeederSyncService::class)->syncResource('prodi');

        $this->assertSame(1, $result['created']);
        $this->assertSame(1, Prodi::count());
        $this->assertSame(0, TahunAkademik::count());
        $this->assertSame(0, DB::table('mahasiswa')->count());
        $this->assertSame(0, DB::table('dosen')->count());
        Http::assertNotSent(fn ($request) => in_array($request['act'] ?? '', ['GetTahunAjaran', 'GetListMahasiswa', 'GetListDosen'], true));
    }

    public function test_lecturer_resource_sync_only_updates_active_lecturers(): void
    {
        $this->fakeFeeder();

        $result = app(NeoFeederSyncService::class)->syncResource('dosen');

        $this->assertSame(1, $result['created']);
        $this->assertSame(1, DB::table('dosen')->count());
        $this->assertSame(1, DB::table('auth')->whereNotNull('id_dosen')->count());
        $this->assertSame(0, Prodi::count());
        $this->assertSame(0, Mahasiswa::count());
        $this->assertSame(0, TahunAkademik::count());
        Http::assertNotSent(fn ($request) => in_array($request['act'] ?? '', ['GetTahunAjaran', 'GetAllProdi', 'GetListMahasiswa'], true));
    }

    public function test_plain_http_is_blocked_unless_explicitly_allowed(): void
    {
        config([
            'services.neo_feeder.url' => 'http://feeder.example.test/ws/live2.php',
            'services.neo_feeder.allow_insecure_http' => false,
        ]);
        Http::fake();

        try {
            app(NeoFeederClient::class)->getToken();
            $this->fail('Expected HTTP security guard to reject the Feeder connection.');
        } catch (NeoFeederException $exception) {
            $this->assertStringContainsString('HTTP tanpa enkripsi', $exception->getMessage());
        }

        Http::assertNothingSent();
    }

    public function test_plain_http_to_public_ip_is_allowed_when_explicitly_enabled(): void
    {
        config([
            'services.neo_feeder.url' => 'http://203.0.113.10:3003/ws/live2.php',
            'services.neo_feeder.allow_insecure_http' => true,
        ]);
        Http::fake([
            'http://203.0.113.10:3003/ws/live2.php' => Http::response([
                'error_code' => 0,
                'data' => ['token' => 'test-token'],
            ]),
        ]);

        $this->assertSame('test-token', app(NeoFeederClient::class)->getToken());
        Http::assertSent(fn ($request) => $request->url() === 'http://203.0.113.10:3003/ws/live2.php');
    }

    private function fakeFeeder(): void
    {
        Http::fake(function ($request) {
            return match ($request['act'] ?? '') {
                'GetToken' => Http::response(['error_code' => 0, 'data' => ['token' => 'test-token']]),
                'GetTahunAjaran' => Http::response(['error_code' => 0, 'data' => [[
                    'id_tahun_ajaran' => '2024',
                    'nama_tahun_ajaran' => '2024/2025',
                    'a_periode_aktif' => '1',
                ]]]),
                'GetAllProdi' => Http::response(['error_code' => 0, 'data' => [[
                    'id_prodi' => 'feeder-prodi-1',
                    'kode_program_studi' => 'TI',
                    'nama_program_studi' => 'Teknik Informatika',
                    'status' => 'Aktif',
                ]]]),
                'GetListMahasiswa' => Http::response(['error_code' => 0, 'data' => [
                    [
                        'nim' => '20240001',
                        'nama_mahasiswa' => 'Mahasiswa Aktif',
                        'id_prodi' => 'feeder-prodi-1',
                        'id_periode_masuk' => '20241',
                        'no_telepon' => '08123456789',
                        'nama_status_mahasiswa' => 'AKTIF',
                    ],
                    [
                        'nim' => '20240002',
                        'nama_mahasiswa' => 'Mahasiswa Cuti',
                        'id_prodi' => 'feeder-prodi-1',
                        'nama_status_mahasiswa' => 'CUTI',
                    ],
                ]]),
                'GetListDosen' => Http::response(['error_code' => 0, 'data' => [[
                    'nuptk' => '1234567890123456',
                    'nama_dosen' => 'Dosen Aktif',
                    'email' => 'dosen@example.test',
                    'nama_status_aktif' => 'AKTIF',
                ]]]),
                default => Http::response(['error_code' => 1, 'error_desc' => 'Unexpected action']),
            };
        });
    }
}
