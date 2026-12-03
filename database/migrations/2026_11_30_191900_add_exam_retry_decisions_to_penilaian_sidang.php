<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penilaian_sidang', function (Blueprint $table) {
            $table->boolean('rekomendasi_ujian_ulang')->nullable();
            $table->boolean('keputusan_ujian_ulang')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('penilaian_sidang', function (Blueprint $table) {
            $table->dropColumn(['rekomendasi_ujian_ulang', 'keputusan_ujian_ulang']);
        });
    }
};
