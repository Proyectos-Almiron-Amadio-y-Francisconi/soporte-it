<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TServiciosController;
use App\Http\Controllers\TContratacionesController;

// La página de inicio lleva al listado de servicios
Route::get("/", function () {
    return redirect("/servicios/todos");
});

// Listado de servicios
Route::get("/servicios/todos", [TServiciosController::class, "index"]);

// Filtro de servicios por categoría
Route::post("/servicios/filtrar", [TServiciosController::class, "buscar"]);

// Publicar un servicio nuevo
Route::get("/servicios/agregar", [TServiciosController::class, "create"]);
Route::post("/servicios/creando", [TServiciosController::class, "store"]);

// Editar un servicio
Route::get("/servicios/editar/{id}", [TServiciosController::class, "edit"]);
Route::post("/servicios/editando", [TServiciosController::class, "update"]);

// Borrar un servicio
Route::post("/servicios/borrar/{id}", [TServiciosController::class, "destroy"]);

// Listado de solicitudes
Route::get("/contrataciones/todas", [TContratacionesController::class, "index"]);

// Solicitar un servicio
Route::get("/contrataciones/agregar/{id}", [TContratacionesController::class, "create"]);
Route::post("/contrataciones/creando", [TContratacionesController::class, "store"]);