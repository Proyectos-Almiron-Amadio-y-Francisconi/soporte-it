<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TServiciosController;
use App\Http\Controllers\TContratacionesController;
use App\Http\Controllers\TUsuariosController;

// La página de inicio lleva al listado de servicios
Route::get("/", function () {
    return redirect("/servicios/todos");
});

// Listado de servicios
Route::get("/servicios/todos", [TServiciosController::class, "fnVerTodos"]);

// Filtro de servicios por categoría
Route::post("/servicios/filtrar", [TServiciosController::class, "fnBuscar"]);

// Publicar un servicio nuevo
Route::get("/servicios/agregar", [TServiciosController::class, "fnCrear"]);
Route::post("/servicios/creando", [TServiciosController::class, "fnGuardar"]);

// Editar un servicio
Route::get("/servicios/editar/{id}", [TServiciosController::class, "fnEditar"]);
Route::post("/servicios/editando", [TServiciosController::class, "fnActualizar"]);

// Borrar un servicio
Route::post("/servicios/borrar/{id}", [TServiciosController::class, "fnBorrar"]);

// Listado de solicitudes
Route::get("/contrataciones/todas", [TContratacionesController::class, "fnVerTodas"]);

// Solicitar un servicio
Route::get("/contrataciones/agregar/{id}", [TContratacionesController::class, "fnCrear"]);
Route::post("/contrataciones/creando", [TContratacionesController::class, "fnGuardar"]);

// Crear un usuario nuevo
Route::get("/usuarios/agregar", [TUsuariosController::class, "fnCrear"]);
Route::post("/usuarios/creando", [TUsuariosController::class, "fnGuardar"]);