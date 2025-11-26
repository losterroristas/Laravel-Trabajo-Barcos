<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBarcosTable extends Migration
{
    public function up()
    {
        Schema::create('barcos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->integer('capacidad')->unsigned();
            $table->string('capitan');
            $table->foreignId('categoria_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('barcos');
    }
}
