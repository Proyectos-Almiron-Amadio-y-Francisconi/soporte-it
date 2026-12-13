<?php

use App\Models\TCategorias;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Crea la tabla TCategorias y carga las 3 categorías del sistema
    public function up(): void
    {
        Schema::create('TCategorias', function (Blueprint $table) {
            $table->id('_id');
            $table->string('_nombre');
            $table->string('_descripcion')->nullable();
            // Eloquent necesita las columnas created_at y updated_at
            $table->timestamps();
        });

        // Las categorías siempre son las mismas, así que se cargan acá
        TCategorias::create(["_nombre" => "Hardware", "_descripcion" => "Reparación y mantenimiento de equipos"]);
        TCategorias::create(["_nombre" => "Software", "_descripcion" => "Instalación y configuración de programas"]);
        TCategorias::create(["_nombre" => "Redes", "_descripcion" => "Internet, WiFi y cableado"]);
    }

    // Borra la tabla si se deshace la migración
    public function down(): void
    {
        Schema::dropIfExists('TCategorias');
    }
};