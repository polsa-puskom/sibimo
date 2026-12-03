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
        Schema::create('bimbingan_pkl', function (Blueprint $table) {
            $table->bigIncrements('id_bimbinganpkl');

            // Relasi Mahasiswa dan Dosen Pembimbing
            $table->unsignedBigInteger('id_mahasiswa');
            $table->unsignedBigInteger('id_dosen');

            // Isi bimbingan dari mahasiswa
            $table->text('materi'); // topik atau isi bimbingan
            $table->string('file')->nullable(); // file dari mahasiswa (overwrite)
            $table->text('catatan')->nullable(); // catatan tambahan mahasiswa

            // Tanggal otomatis saat mahasiswa kirim bimbingan
            $table->date('tanggal_bimbingan');


            // Respon dari dosen
            $table->text('balasan')->nullable(); // komentar atau respon dosen
            $table->string('file_balasan')->nullable(); // file balasan dosen (overwrite)

            // Status bimbingan
            $table->enum('status', ['pending', 'acc', 'revisi'])->default('pending');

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
        Schema::dropIfExists('bimbingan_pkl');
    }
};
