<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDosenRoleTable extends Migration
{
    public function up()
    {
        Schema::create('dosen_role', function (Blueprint $table) {
            $table->bigIncrements('id_dosenrole');
            $table->unsignedBigInteger('id_dosen');
            $table->enum('role', ['kaprodi', 'dospem', 'direktur']);
            $table->timestamps();

            $table->foreign('id_dosen')->references('id_dosen')->on('dosen')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('dosen_role');
    }
}

