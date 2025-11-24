<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('producto', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion');
            //$table->unsignedInteger('stock');
            $table->unsignedDouble('precio');
            $table->string('imagen')->nullable();
            $table->string('url')->nullable();
            $table->unsignedBigInteger('promocion_id')->nullable();
            $table->unsignedBigInteger('subcategoria_id');
            $table->foreign('promocion_id')->references('id')->on('promocions')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('subcategoria_id')->references('id')->on('subcategoria')->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('producto');
    }
};
