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
        Schema::create('persyaratan_ta', function (Blueprint $table) {
            $table->bigIncrements('id_syarat_ta');
            $table->unsignedBigInteger('id_mahasiswa');
            $table->string('krs'); // path file gambar
            $table->string('form_distribusi');
            $table->string('lembar_bimbingan_pkl');
            $table->timestamps();

            $table->foreign('id_mahasiswa')->references('id_mahasiswa')->on('mahasiswa')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('persyaratan_ta');
    }
};
