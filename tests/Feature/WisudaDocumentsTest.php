<?php

namespace Tests\Feature;

use App\Models\Auth as AuthModel;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use App\Services\WisudawanQuery;
use Tests\TestCase;

class WisudaDocumentsTest extends TestCase
{
    private AuthModel $mahasiswaUser;
    private int $revisiId;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.foreign_key_constraints' => false,
            'session.driver' => 'array',
        ]);
        DB::purge('sqlite');

        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->bigIncrements('id_mahasiswa');
            $table->string('nim');
            $table->string('nama_mahasiswa');
            $table->unsignedBigInteger('id_prodi');
        });
        Schema::create('prodi', function (Blueprint $table) {
            $table->bigIncrements('id_prodi');
            $table->string('nama_prodi');
        });
        Schema::create('auth', function (Blueprint $table) {
            $table->bigIncrements('id_auth');
            $table->unsignedBigInteger('id_mahasiswa')->nullable();
            $table->unsignedBigInteger('id_pegawai')->nullable();
            $table->string('password')->nullable();
            $table->string('role')->nullable();
        });
        Schema::create('pegawai', function (Blueprint $table) {
            $table->bigIncrements('id_pegawai');
            $table->string('nama_pegawai');
        });
        Schema::create('pengajuan_ta', function (Blueprint $table) {
            $table->bigIncrements('id_pengajuanta');
            $table->unsignedBigInteger('id_mahasiswa');
            $table->string('judul_laporan');
            $table->string('status');
        });
        Schema::create('sidang', function (Blueprint $table) {
            $table->bigIncrements('id_sidang');
            $table->unsignedBigInteger('id_mahasiswa');
            $table->string('status');
            $table->date('tanggal_sidang')->nullable();
        });
        Schema::create('penilaian_sidang', function (Blueprint $table) {
            $table->bigIncrements('id_penilaian');
            $table->unsignedBigInteger('id_sidang');
            $table->string('peran');
            $table->boolean('revisi')->nullable();
        });
        Schema::create('revisi_ta', function (Blueprint $table) {
            $table->bigIncrements('id_revisi_ta');
            $table->unsignedBigInteger('id_sidang');
            $table->unsignedBigInteger('id_mahasiswa');
            $table->string('status_ketua');
            $table->string('status_penguji');
            $table->string('status_pembimbing');
            $table->string('file_lembar_pengesahan')->nullable();
            $table->string('file_lembar_persetujuan')->nullable();
            $table->timestamps();
        });

        $prodiId = DB::table('prodi')->insertGetId([
            'nama_prodi' => 'Program Studi Uji',
        ], 'id_prodi');
        $mahasiswaId = DB::table('mahasiswa')->insertGetId([
            'nim' => '20260001',
            'nama_mahasiswa' => 'Mahasiswa Uji',
            'id_prodi' => $prodiId,
        ], 'id_mahasiswa');
        DB::table('pengajuan_ta')->insert([
            'id_mahasiswa' => $mahasiswaId,
            'judul_laporan' => 'Judul TA Uji',
            'status' => 'approved',
        ]);
        $this->mahasiswaUser = AuthModel::create([
            'id_mahasiswa' => $mahasiswaId,
            'password' => 'password',
            'role' => 'mahasiswa',
        ]);
        $sidangId = DB::table('sidang')->insertGetId([
            'id_mahasiswa' => $mahasiswaId,
            'status' => 'selesai',
        ], 'id_sidang');
        DB::table('penilaian_sidang')->insert([
            'id_sidang' => $sidangId,
            'peran' => 'ketua',
            'revisi' => true,
        ]);
        $this->revisiId = DB::table('revisi_ta')->insertGetId([
            'id_sidang' => $sidangId,
            'id_mahasiswa' => $mahasiswaId,
            'status_ketua' => 'acc',
            'status_penguji' => 'acc',
            'status_pembimbing' => 'acc',
            'created_at' => now(),
            'updated_at' => now(),
        ], 'id_revisi_ta');

        Storage::fake('local');
    }

    public function test_student_can_upload_jpeg_and_pdf_documents(): void
    {
        $this->actingAs($this->mahasiswaUser);

        $this->from(route('mahasiswa.pendaftaran-wisuda.index'))
            ->post(route('mahasiswa.pendaftaran-wisuda.upload-berkas', 'lembar-pengesahan'), [
                'berkas' => UploadedFile::fake()->create('pengesahan.jpg', 20, 'image/jpeg'),
            ])
            ->assertRedirect(route('mahasiswa.pendaftaran-wisuda.index'));

        $this->from(route('mahasiswa.pendaftaran-wisuda.index'))
            ->post(route('mahasiswa.pendaftaran-wisuda.upload-berkas', 'lembar-persetujuan'), [
                'berkas' => UploadedFile::fake()->create('persetujuan.pdf', 20, 'application/pdf'),
            ])
            ->assertRedirect(route('mahasiswa.pendaftaran-wisuda.index'));

        $revisi = DB::table('revisi_ta')->where('id_revisi_ta', $this->revisiId)->first();
        $this->assertNotEmpty($revisi->file_lembar_pengesahan);
        $this->assertNotEmpty($revisi->file_lembar_persetujuan);
        Storage::disk('local')->assertExists($revisi->file_lembar_pengesahan);
        Storage::disk('local')->assertExists($revisi->file_lembar_persetujuan);
    }

    public function test_student_cannot_upload_unsupported_formats_or_before_all_reviewers_approve(): void
    {
        $this->actingAs($this->mahasiswaUser);
        $url = route('mahasiswa.pendaftaran-wisuda.upload-berkas', 'lembar-pengesahan');

        $this->from(route('mahasiswa.pendaftaran-wisuda.index'))
            ->post($url, [
                'berkas' => UploadedFile::fake()->create('pengesahan.png', 20, 'image/png'),
            ])
            ->assertSessionHasErrors('berkas');

        DB::table('revisi_ta')->where('id_revisi_ta', $this->revisiId)
            ->update(['status_penguji' => 'pending']);

        $this->post($url, [
            'berkas' => UploadedFile::fake()->create('pengesahan.jpg', 20, 'image/jpeg'),
        ])->assertForbidden();
    }

    public function test_academic_can_view_the_wisudawan_list_and_open_uploaded_files(): void
    {
        $this->actingAs($this->mahasiswaUser)
            ->from(route('mahasiswa.pendaftaran-wisuda.index'))
            ->post(route('mahasiswa.pendaftaran-wisuda.upload-berkas', 'lembar-pengesahan'), [
                'berkas' => UploadedFile::fake()->create('pengesahan.jpg', 20, 'image/jpeg'),
            ])
            ->assertRedirect(route('mahasiswa.pendaftaran-wisuda.index'));

        $pegawaiId = DB::table('pegawai')->insertGetId([
            'nama_pegawai' => 'Akademik Uji',
        ], 'id_pegawai');
        $akademik = AuthModel::create([
            'id_pegawai' => $pegawaiId,
            'password' => 'password',
            'role' => 'akademik',
        ]);

        $this->actingAs($akademik)
            ->get(route('akademik.daftar-wisudawan.index'))
            ->assertOk()
            ->assertSee('<title>Daftar Wisudawan</title>', false)
            ->assertSee('.sidebar .nav-link.DaftarWisudawan', false)
            ->assertSee('Program Studi Uji')
            ->assertSee('Mahasiswa Uji')
            ->assertSee('Lembar Persetujuan');

        $this->get(route('akademik.daftar-wisudawan.berkas', [
            'idMahasiswa' => $this->mahasiswaUser->id_mahasiswa,
            'jenis' => 'lembar-pengesahan',
        ]))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg');
    }

    public function test_wisudawan_query_returns_only_fully_approved_candidates(): void
    {
        $wisudawan = app(WisudawanQuery::class)->get();

        $this->assertCount(1, $wisudawan);
        $this->assertSame('Mahasiswa Uji', $wisudawan->first()->nama_mahasiswa);
        $this->assertSame('Judul TA Uji', $wisudawan->first()->judul_laporan);

        DB::table('revisi_ta')->where('id_revisi_ta', $this->revisiId)
            ->update(['status_pembimbing' => 'pending']);

        $this->assertCount(0, app(WisudawanQuery::class)->get());
    }
}
