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
            // 🔹 Full Bab Mahasiswa ke Kaprodi
            $table->string('file_fb')->nullable();
            $table->text('note')->nullable(); // Catatan dari mahasiswa

            // 🔹 Balasan dari Kaprodi ke Mahasiswa
            $table->string('balasan_fb')->nullable(); // File balasan kaprodi
            $table->text('note_fb_balasan')->nullable(); // Catatan dari kaprodi

            // 🔹 Status Full Bab
            $table->enum('status_fb', ['pending', 'setujui', 'tolak'])->default('pending');

            // 🔹 Status akhir bimbingan dengan dospem
            $table->boolean('is_selesai_dospem')->default(false);
            $table->timestamp('waktu_selesai_dospem')->nullable();

            // 🔹 Tanda Tangan QR (opsional)
            $table->text('qr_dospem')->nullable();
            $table->text('qr_kaprodi')->nullable();

            // 🔹 Waktu finalisasi dari kaprodi
            $table->timestamp('waktu_selesai_kaprodi')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bimbingan_pkl', function (Blueprint $table) {
            $table->dropColumn([
                'file_fb',
                'note',
                'balasan_fb',
                'note_fb_balasan',
                'status_fb',
                'is_selesai_dospem',
                'waktu_selesai_dospem',
                'qr_dospem',
                'qr_kaprodi',
                'waktu_selesai_kaprodi',
            ]);
        });
    }
};
