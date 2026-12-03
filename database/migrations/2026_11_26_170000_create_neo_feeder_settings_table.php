<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('neo_feeder_settings', function (Blueprint $table) {
            $table->id();
            $table->text('url')->nullable();
            $table->text('username')->nullable();
            $table->text('password')->nullable();
            $table->unsignedSmallInteger('timeout')->default(60);
            $table->unsignedSmallInteger('page_size')->default(500);
            $table->boolean('allow_insecure_http')->default(false);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('neo_feeder_settings');
    }
};
