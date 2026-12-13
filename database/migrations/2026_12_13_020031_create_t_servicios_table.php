<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Crea la tabla TServicios
    public function up(): void
    {
        Schema::create('TServicios', function (Blueprint $table) {
            $table->id('_id');
            // Usuario que ofrece el servicio y categoría a la que pertenece
            $table->integer('_idPrestador');
            $table->integer('_idCategoria');
            $table->string('_titulo');
            $table->string('_descripcion')->nullable();
            $table->double('_precio');
            // Eloquent necesita las columnas created_at y updated_at
            $table->timestamps();

            // Claves foráneas hacia TCategorias y TUsuarios
            $table->foreign('_idCategoria')->references('_id')->on('TCategorias');
            $table->foreign('_idPrestador')->references('_id')->on('TUsuarios');
        });
    }

    // Borra la tabla si se deshace la migración
    public function down(): void
    {
        Schema::dropIfExists('TServicios');
    }
};