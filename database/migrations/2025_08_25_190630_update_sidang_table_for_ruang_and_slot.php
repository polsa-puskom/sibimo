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
        Schema::table('sidang', function (Blueprint $table) {
            // Hapus kolom lama
            $table->dropColumn(['jam_sidang', 'ruang']);

            // Tambah foreign key baru
            $table->unsignedBigInteger('id_ruang_sidang')->nullable()->after('tanggal_sidang');
            $table->unsignedBigInteger('id_waktu_sidang')->nullable()->after('id_ruang_sidang');

            // Foreign key constraints
            $table->foreign('id_ruang_sidang')
                ->references('id_ruang_sidang')
                ->on('ruang_sidang')
                ->onDelete('set null');

            $table->foreign('id_waktu_sidang')
                ->references('id_waktu_sidang')
                ->on('slot_waktu_sidang')
                ->onDelete('set null');

            // Unique constraint untuk mencegah bentrok jadwal
            $table->unique(['tanggal_sidang', 'id_ruang_sidang', 'id_waktu_sidang'], 'unique_jadwal_sidang');
        });
    }

    public function down(): void
    {
        Schema::table('sidang', function (Blueprint $table) {
            $table->dropForeign(['id_ruang_sidang']);
            $table->dropForeign(['id_waktu_sidang']);
            $table->dropUnique('unique_jadwal_sidang');

            $table->dropColumn(['id_ruang_sidang', 'id_waktu_sidang']);

            // Kembalikan kolom lama
            $table->time('jam_sidang')->nullable();
            $table->enum('ruang', ['A.1.1', 'A.1.2', 'B.2.1', 'LS.1', 'LS.2'])->nullable();
        });
    }

};
