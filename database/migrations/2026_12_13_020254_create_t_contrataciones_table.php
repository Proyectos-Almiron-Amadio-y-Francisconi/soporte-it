<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Crea la tabla TContrataciones
    public function up(): void
    {
        Schema::create('TContrataciones', function (Blueprint $table) {
            $table->id('_id');
            // Servicio que se solicita y cliente que lo solicita
            $table->integer('_idServicio');
            $table->integer('_idCliente');
            // Estado de la solicitud, al crearla queda "pendiente"
            $table->string('_estado')->default('pendiente');
            $table->string('_mensaje')->nullable();
            // Eloquent necesita las columnas created_at y updated_at
            $table->timestamps();

            // Claves foráneas hacia TUsuarios y TServicios
            $table->foreign('_idCliente')->references('_id')->on('TUsuarios');
            $table->foreign('_idServicio')->references('_id')->on('TServicios');
        });
    }

    // Borra la tabla si se deshace la migración
    public function down(): void
    {
        Schema::dropIfExists('TContrataciones');
    }
};