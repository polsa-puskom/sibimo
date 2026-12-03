<?php

namespace Tests\Feature;

use App\Http\Controllers\Akademik\PanelInformasiController;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AcademicInformationUploadTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.foreign_key_constraints' => false,
        ]);
        DB::purge('sqlite');

        Schema::create('akademik_files', function (Blueprint $table) {
            $table->bigIncrements('id_akademik_file');
            $table->string('type');
            $table->string('file_path');
            $table->timestamps();
        });

        Storage::fake('public');
    }

    public function test_academic_information_upload_accepts_jpg_and_jpeg(): void
    {
        foreach (['informasi.jpg', 'informasi.jpeg'] as $name) {
            $request = Request::create('/', 'POST', [], [], [
                'file' => UploadedFile::fake()->image($name),
            ]);

            (new PanelInformasiController())->upload($request, 'informasi');

            Storage::disk('public')->assertExists('uploads/akademik/informasi/informasi-file.jpg');
        }

        $this->assertDatabaseHas('akademik_files', [
            'type' => 'informasi',
            'file_path' => 'uploads/akademik/informasi/informasi-file.jpg',
        ]);
    }

    public function test_academic_information_upload_rejects_pdf(): void
    {
        $request = Request::create('/', 'POST', [], [], [
            'file' => UploadedFile::fake()->create('informasi.pdf', 10, 'application/pdf'),
        ]);

        $this->expectException(ValidationException::class);

        (new PanelInformasiController())->upload($request, 'informasi');
    }
}
