<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('persyaratan_ta', function (Blueprint $table) {
            $table->string('lembar_persetujuan_pkl')->nullable();
            $table->string('pengesahan_pkl')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('persyaratan_ta', function (Blueprint $table) {
            $table->dropColumn(['lembar_persetujuan_pkl', 'pengesahan_pkl']);
        });
    }
};
