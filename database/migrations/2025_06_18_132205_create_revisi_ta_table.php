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
        Schema::create('revisi_ta', function (Blueprint $table) {
            
            $table->bigIncrements('id_revisi_ta');
            $table->unsignedBigInteger('id_sidang');
            $table->unsignedBigInteger('id_mahasiswa');
            $table->string('file_revisi');

            // Status koreksi dosen
            $table->enum('status_ketua', ['pending', 'acc', 'reject'])->default('pending');
            $table->enum('status_penguji', ['pending', 'acc', 'reject'])->default('pending');

            // Komentar koreksi opsional
            $table->text('catatan_ketua')->nullable();
            $table->text('catatan_penguji')->nullable();

            // Approve akhir oleh pembimbing
            $table->enum('status_pembimbing', ['pending', 'approved'])->default('pending');

            $table->timestamps();

            $table->foreign('id_sidang')->references('id_sidang')->on('sidang')->onDelete('cascade');
            $table->foreign('id_mahasiswa')->references('id_mahasiswa')->on('mahasiswa')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('revisi_ta');
    }
};
