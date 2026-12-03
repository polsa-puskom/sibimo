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
        Schema::create('riwayat_bimbinganta', function (Blueprint $table) {
            $table->bigIncrements('id_riwayat_bimbinganta');
            $table->unsignedBigInteger('id_bimbinganta')->nullable();
            $table->unsignedBigInteger('id_mahasiswa');
            $table->unsignedBigInteger('id_dosen');
            $table->date('tanggal_bimbingan');
            $table->text('materi');
            $table->enum('status', ['acc', 'revisi']);
            $table->timestamps();

            // Foreign key relasi
            $table->foreign('id_mahasiswa')->references('id_mahasiswa')->on('mahasiswa')->onDelete('cascade');
            $table->foreign('id_dosen')->references('id_dosen')->on('dosen')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_bimbinganta');
    }
};
