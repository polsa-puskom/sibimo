<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bukti_pembayaran', function (Blueprint $table) {
            $table->bigIncrements('id_bukti_pembayaran');
            $table->unsignedBigInteger('id_mahasiswa');
            $table->enum('jenis', ['pkl', 'ta']);
            $table->string('file_path');
            $table->timestamps();

            $table->unique(['id_mahasiswa', 'jenis']);
            $table->foreign('id_mahasiswa')
                ->references('id_mahasiswa')
                ->on('mahasiswa')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukti_pembayaran');
    }
};
