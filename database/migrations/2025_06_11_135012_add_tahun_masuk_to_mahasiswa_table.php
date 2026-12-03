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
        Schema::table('mahasiswa', function (Blueprint $table) {
            Schema::table('mahasiswa', function (Blueprint $table) {
                $table->year('tahun_masuk')->after('nim')->nullable();
                $table->string('pekerjaan_ayah', 100)->after('nik_ayah')->nullable();
                $table->string('pekerjaan_ibu', 100)->after('nik_ibu')->nullable();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mahasiswa', function (Blueprint $table) {
            //
        });
    }
};
