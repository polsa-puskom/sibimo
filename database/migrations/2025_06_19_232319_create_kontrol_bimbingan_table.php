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
        Schema::create('kontrol_bimbingan', function (Blueprint $table) {
            $table->bigIncrements('id_kontrol_bimbingan');
            $table->unsignedBigInteger('id_prodi');
            $table->enum('jenis_bimbingan', ['pkl', 'ta']); // Jenis bimbingan yang dikontrol
            $table->integer('tahun_masuk')->nullable();
            $table->boolean('status_akses')->default(false); // True = dibuka, False = ditutup
            $table->date('tanggal_mulai')->nullable(); // Bisa dikosongkan dulu
            $table->date('tanggal_selesai')->nullable();
            $table->timestamps();

            $table->foreign('id_prodi')->references('id_prodi')->on('prodi')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kontrol_bimbingan');
    }
};
