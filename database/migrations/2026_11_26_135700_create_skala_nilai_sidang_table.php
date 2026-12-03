<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skala_nilai_sidang', function (Blueprint $table) {
            $table->id();
            $table->decimal('nilai_min', 5, 2)->unique();
            $table->string('nilai_huruf', 10)->unique();
            $table->string('keterangan', 20);
            $table->timestamps();
        });

        $now = now();
        DB::table('skala_nilai_sidang')->insert([
            ['nilai_min' => 85, 'nilai_huruf' => 'A', 'keterangan' => 'lulus', 'created_at' => $now, 'updated_at' => $now],
            ['nilai_min' => 80, 'nilai_huruf' => 'A-', 'keterangan' => 'lulus', 'created_at' => $now, 'updated_at' => $now],
            ['nilai_min' => 75, 'nilai_huruf' => 'B+', 'keterangan' => 'lulus', 'created_at' => $now, 'updated_at' => $now],
            ['nilai_min' => 70, 'nilai_huruf' => 'B', 'keterangan' => 'lulus', 'created_at' => $now, 'updated_at' => $now],
            ['nilai_min' => 65, 'nilai_huruf' => 'B-', 'keterangan' => 'lulus', 'created_at' => $now, 'updated_at' => $now],
            ['nilai_min' => 60, 'nilai_huruf' => 'C+', 'keterangan' => 'lulus', 'created_at' => $now, 'updated_at' => $now],
            ['nilai_min' => 55, 'nilai_huruf' => 'C', 'keterangan' => 'lulus', 'created_at' => $now, 'updated_at' => $now],
            ['nilai_min' => 50, 'nilai_huruf' => 'C-', 'keterangan' => 'lulus', 'created_at' => $now, 'updated_at' => $now],
            ['nilai_min' => 40, 'nilai_huruf' => 'D', 'keterangan' => 'ujian ulang', 'created_at' => $now, 'updated_at' => $now],
            ['nilai_min' => 0, 'nilai_huruf' => 'E', 'keterangan' => 'ujian ulang', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('skala_nilai_sidang');
    }
};
