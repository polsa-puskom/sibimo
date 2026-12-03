<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('penilaian_sidang', function (Blueprint $table) {
            $table->text('catatan_ketua')->nullable()->after('revisi');
            $table->text('catatan_penguji')->nullable()->after('catatan_ketua');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penilaian_sidang', function (Blueprint $table) {
            $table->dropColumn('catatan_ketua');
            $table->dropColumn('catatan_penguji');
        });
    }
};
