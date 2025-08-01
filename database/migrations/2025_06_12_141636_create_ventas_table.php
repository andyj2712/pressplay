<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('videojuego_id'); // Relación con videojuego
            $table->string('nombre_cliente');
            $table->integer('cantidad');
            $table->decimal('precio', 8, 2); // Precio unitario
            $table->date('fecha_venta');
            $table->time('hora_venta');
            $table->timestamps();

            $table->foreign('videojuego_id')
                ->references('id')
                ->on('videojuegos')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('ventas');
    }
};
