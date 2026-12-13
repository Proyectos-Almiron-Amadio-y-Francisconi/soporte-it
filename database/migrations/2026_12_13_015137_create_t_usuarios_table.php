<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Crea la tabla TUsuarios
    public function up(): void
    {
        Schema::create('TUsuarios', function (Blueprint $table) {
            $table->id('_id');
            $table->string('_nombre');
            // El email no se puede repetir
            $table->string('_email')->unique();
            // Contraseña guardada encriptada
            $table->string('_clave');
            // Eloquent necesita las columnas created_at y updated_at
            $table->timestamps();
        });
    }

    // Borra la tabla si se deshace la migración
    public function down(): void
    {
        Schema::dropIfExists('TUsuarios');
    }
};