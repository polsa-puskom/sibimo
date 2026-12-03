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
        Schema::create('slot_waktu_sidang', function (Blueprint $table) {
            $table->bigIncrements('id_waktu_sidang');
            $table->time('jam_mulai');  // contoh: 08:00
            $table->time('jam_selesai'); // contoh: 09:00
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('slot_waktu_sidang');
    }
};
