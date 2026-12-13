<?php

namespace App\Http\Controllers;

use App\Models\TUsuarios;
use Illuminate\Http\Request;

class TUsuariosController extends Controller
{
    // Muestra el formulario para crear un usuario
    public function fnCrear()
    {
        return view("vistaCrearUsuario");
    }

    // Guarda el usuario nuevo y vuelve al listado de servicios
    public function fnGuardar(Request $request)
    {
        $request->validate([
            "nmNombre" => "required",
            "nmRol" => "required"
        ]);

        $form = (object)$request->all();

        TUsuarios::create([
            "_nombre" => $form->nmNombre,
            "_email" => $form->nmEmail,
            "_rol" => $form->nmRol
        ]);

        return redirect("/servicios/todos");
    }
}