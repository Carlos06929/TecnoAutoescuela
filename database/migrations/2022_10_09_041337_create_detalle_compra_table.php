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
        Schema::create('detalle_compra', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idcompra');
            $table->unsignedBigInteger('idalmacen');
            $table->unsignedBigInteger('idproducto');
            $table->unsignedInteger('cantidad');
            $table->double('costo');
            $table->double('total');
            $table->timestamps();
            $table->foreign('idcompra')->references('id')->on('compra');
            $table->foreign('idproducto')->references('id')->on('producto');
            $table->foreign('idalmacen')->references('id')->on('almacens');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('detallenotaingresos');
    }
};
