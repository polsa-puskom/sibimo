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
        Schema::table('bimbingan_pkl', function (Blueprint $table) {
            $table->unsignedBigInteger('id_pengajuanpkl')->after('id_bimbinganpkl'); // Sesuaikan posisi jika perlu

            // Optional: foreign key constraint
            $table->foreign('id_pengajuanpkl')->references('id_pengajuanpkl')->on('pengajuan_pkl')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bimbingan_pkl', function (Blueprint $table) {
            //
        });
    }
};
