<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Crea la tabla TCategorias
    public function up(): void
    {
        Schema::create('TCategorias', function (Blueprint $table) {
            $table->id('_id');
            $table->string('_nombre');
            $table->string('_descripcion')->nullable();
            // Eloquent necesita las columnas created_at y updated_at
            $table->timestamps();
        });
    }

    // Borra la tabla si se deshace la migración
    public function down(): void
    {
        Schema::dropIfExists('TCategorias');
    }
};