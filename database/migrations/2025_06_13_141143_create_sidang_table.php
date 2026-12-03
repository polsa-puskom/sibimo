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
        Schema::create('sidang', function (Blueprint $table) {
            $table->bigIncrements('id_sidang');
            $table->unsignedBigInteger('id_mahasiswa');
            $table->unsignedBigInteger('id_dosen_pembimbing');
            $table->unsignedBigInteger('id_dosen_ketua')->nullable();
            $table->unsignedBigInteger('id_dosen_penguji')->nullable();
            $table->date('tanggal_sidang')->nullable();
            $table->time('jam_sidang')->nullable();
            $table->enum('ruang', ['A.1.1', 'A.1.2','B.2.1','LS.1','LS.2'])->nullable();
            $table->enum('status', ['belum_dijadwalkan', 'dijadwalkan', 'selesai'])->default('belum_dijadwalkan');
            $table->timestamps();

            $table->foreign('id_mahasiswa')->references('id_mahasiswa')->on('mahasiswa')->onDelete('cascade');
            $table->foreign('id_dosen_pembimbing')->references('id_dosen')->on('dosen')->onDelete('cascade');
            $table->foreign('id_dosen_ketua')->references('id_dosen')->on('dosen')->onDelete('cascade');
            $table->foreign('id_dosen_penguji')->references('id_dosen')->on('dosen')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sidang');
    }
};
