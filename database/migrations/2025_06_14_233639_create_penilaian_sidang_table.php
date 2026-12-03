<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('penilaian_sidang', function (Blueprint $table) {
            $table->bigIncrements('id_penilaian');
            $table->unsignedBigInteger('id_sidang');
            $table->unsignedBigInteger('id_dosen');
            $table->enum('peran', ['ketua', 'penguji', 'pembimbing']);
            $table->enum('status', ['belum', 'selesai'])->default('belum');

            // Penilaian untuk ketua dan penguji
            $table->integer('sistematika')->nullable();
            $table->integer('penguasaan')->nullable();
            $table->integer('kelayakan')->nullable();
            $table->integer('tingkat_kesulitan')->nullable();
            $table->integer('penyajian')->nullable();

            // Penilaian untuk pembimbing
            $table->integer('kedisiplinan')->nullable();
            $table->integer('etika')->nullable();
            $table->integer('keuletan')->nullable();
            $table->integer('penguasaan_materi')->nullable();

            // Nilai akhir dan informasi tambahan
            $table->float('nilai_akhir')->nullable(); // hasil kalkulasi akhir
            $table->string('nilai_huruf')->nullable(); // A, B+, C-, dll
            $table->enum('keterangan', ['lulus', 'ujian ulang'])->nullable();
            $table->boolean('revisi')->nullable(); // true jika revisi, false jika tidak, null jika belum dinilai
            $table->timestamps();

            $table->foreign('id_sidang')->references('id_sidang')->on('sidang')->onDelete('cascade');
            $table->foreign('id_dosen')->references('id_dosen')->on('dosen')->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian_sidang');
    }
};
