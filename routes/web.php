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

// Aceptar, rechazar o cancelar una solicitud
Route::post("/contrataciones/cambiando", [TContratacionesController::class, "fnCambiarEstado"]);

// Registrarse, iniciar sesión y cerrar sesión
Route::get("/usuarios/registro", [TUsuariosController::class, "fnRegistro"]);
Route::post("/usuarios/registrando", [TUsuariosController::class, "fnGuardar"]);
Route::get("/usuarios/login", [TUsuariosController::class, "fnLogin"]);
Route::post("/usuarios/iniciando", [TUsuariosController::class, "fnIniciar"]);
Route::get("/usuarios/salir", [TUsuariosController::class, "fnSalir"]);