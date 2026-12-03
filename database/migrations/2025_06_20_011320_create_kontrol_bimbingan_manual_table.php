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
        Schema::create('kontrol_bimbingan_manual', function (Blueprint $table) {
            $table->bigIncrements('id_akses_bimbingan_manual');
            $table->unsignedBigInteger('id_mahasiswa');
            $table->enum('jenis_bimbingan', ['pkl', 'ta']);
            $table->timestamps();

            // Foreign key manual tanpa constrained
            $table->foreign('id_mahasiswa')->references('id_mahasiswa')->on('mahasiswa')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kontrol_bimbingan_manual');
    }
};
