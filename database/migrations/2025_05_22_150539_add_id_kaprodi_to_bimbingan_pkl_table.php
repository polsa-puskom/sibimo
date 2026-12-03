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
            $table->unsignedBigInteger('id_kaprodi')->nullable()->after('id_dosen');

            $table->foreign('id_kaprodi')->references('id_kaprodi')->on('kaprodi')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bimbingan_pkl', function (Blueprint $table) {
            $table->dropForeign(['id_kaprodi']);
            $table->dropColumn('id_kaprodi');
        });
    }
};
