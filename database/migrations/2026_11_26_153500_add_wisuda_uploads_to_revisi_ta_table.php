<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('revisi_ta', function (Blueprint $table) {
            $table->string('file_lembar_pengesahan')->nullable();
            $table->string('file_lembar_persetujuan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('revisi_ta', function (Blueprint $table) {
            $table->dropColumn(['file_lembar_pengesahan', 'file_lembar_persetujuan']);
        });
    }
};
