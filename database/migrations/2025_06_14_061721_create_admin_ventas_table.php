<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('admin_ventas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_cliente');
            $table->string('titulo_videojuego');
            $table->integer('cantidad');
            $table->decimal('precio', 8, 2); // Precio unitario
            $table->date('fecha_venta');
            $table->time('hora_venta');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_ventas');
    }
};
