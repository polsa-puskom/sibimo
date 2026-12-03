<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('distribusi_pkl', function (Blueprint $table) {
            $table->bigIncrements('id_distribusipkl');
            $table->unsignedBigInteger('id_mahasiswa');
            $table->unsignedBigInteger('id_bimbinganpkl');

            $table->string('file_fullbab');
            $table->string('nim');
            $table->string('nama_mahasiswa');
            $table->string('prodi');
            $table->date('tanggal_distribusi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('distribusi_pkl');
    }
};
