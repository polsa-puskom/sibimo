<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penilaian_sidang', function (Blueprint $table) {
            $table->boolean('revisi_judul')->nullable();
            $table->text('judul_baru')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('penilaian_sidang', function (Blueprint $table) {
            $table->dropColumn(['revisi_judul', 'judul_baru']);
        });
    }
};
