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
            $table->string('asal_slta', 100)->nullable()->after('nisn');
            $table->string('jurusan_slta', 70)->nullable()->after('asal_slta');
            $table->string('alamat_slta', 250)->nullable()->after('jurusan_slta');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->dropColumn(['asal_slta', 'jurusan_slta', 'alamat_slta']);
        });
    }
};
