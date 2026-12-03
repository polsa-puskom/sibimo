<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('akademik_files', function (Blueprint $table) {
            $table->enum('type', ['informasi', 'panduan', 'panduan_ta', 'panduan_pkl'])->change();
        });
    }

    public function down(): void
    {
        DB::table('akademik_files')
            ->whereIn('type', ['panduan_ta', 'panduan_pkl'])
            ->update(['type' => 'panduan']);

        Schema::table('akademik_files', function (Blueprint $table) {
            $table->enum('type', ['informasi', 'panduan'])->change();
        });
    }
};
