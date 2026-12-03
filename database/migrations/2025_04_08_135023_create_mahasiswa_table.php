<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->bigIncrements('id_mahasiswa');
            $table->string('nama_mahasiswa', 100)->nullable();
            $table->char('jenis_kelamin', 1)->nullable();
            $table->decimal('rt', 2, 0)->nullable();
            $table->decimal('rw', 2, 0)->nullable();
            $table->string('dusun', 60)->nullable();
            $table->string('kelurahan', 60)->nullable();
            $table->char('kode_pos', 5)->nullable();
            $table->char('nisn', 10)->nullable();
            $table->char('nik', 16)->nullable();
            $table->string('tempat_lahir', 32)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('nim')->unique()->nullable();
            $table->string('no_telepon', 20)->nullable();
            $table->string('kelas', 10)->nullable();
            $table->enum('prodi', [
                'Teknik Informatika',
                'Akuntansi',
                'Administrasi Bisnis',
                'Bisnis Digital',
                'Teknik Rekayasa Perangkat Lunak'
            ])->nullable();
            $table->string('nama_ayah', 100)->nullable();
            $table->date('tanggal_lahir_ayah')->nullable();
            $table->char('nik_ayah', 16)->nullable();
            $table->decimal('id_jenjang_pendidikan_ayah', 2, 0)->nullable();
            $table->string('nama_ibu_kandung', 100)->nullable();
            $table->date('tanggal_lahir_ibu')->nullable();
            $table->char('nik_ibu', 16)->nullable();
            $table->decimal('id_jenjang_pendidikan_ibu', 2, 0)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
    }
};

