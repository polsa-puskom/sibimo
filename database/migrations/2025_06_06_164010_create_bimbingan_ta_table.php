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
        Schema::create('bimbingan_ta', function (Blueprint $table) {
            $table->bigIncrements('id_bimbinganta'); 
            $table->unsignedBigInteger('id_mahasiswa');
            $table->unsignedBigInteger('id_dosen');
            $table->unsignedBigInteger('id_pengajuanta');
            $table->text('materi')->nullable(); // topik atau isi bimbingan
            $table->string('file')->nullable(); // file dari mahasiswa (overwrite)
            $table->text('catatan')->nullable(); // catatan tambahan mahasiswa
            $table->date('tanggal_bimbingan')->nullable();
            $table->text('balasan')->nullable(); // komentar atau respon dosen
            $table->string('file_balasan')->nullable(); // file balasan dosen (overwrite)
            $table->enum('status', ['pending', 'acc', 'revisi'])->default('pending');
            $table->boolean('is_selesai_dospem')->default(false);
            $table->timestamp('waktu_selesai_dospem')->nullable();
            $table->timestamps();

            // Foreign key relasi
            $table->foreign('id_mahasiswa')->references('id_mahasiswa')->on('mahasiswa')->onDelete('cascade');
            $table->foreign('id_dosen')->references('id_dosen')->on('dosen')->onDelete('cascade');
            $table->foreign('id_pengajuanta')->references('id_pengajuanta')->on('pengajuan_ta')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bimbingan_ta');
    }
};
