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
        Schema::create('berkas_mahasiswa', function (Blueprint $table) {
            $table->bigIncrements('id_berkas');
            $table->unsignedBigInteger('id_mahasiswa')->unique();
            $table->string('kk')->nullable(); // path file KK
            $table->string('akte_kelahiran')->nullable(); // path file Akte
            $table->string('ijasah')->nullable(); // path file Ijazah
            $table->timestamps();

            $table->foreign('id_mahasiswa')->references('id_mahasiswa')->on('mahasiswa')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berkas_mahasiswa');
    }
};
