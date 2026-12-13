<?php

namespace App\Http\Controllers;

use App\Models\TUsuarios;
use Illuminate\Http\Request;

class TUsuariosController extends Controller
{
    // Muestra el formulario para registrarse
    public function fnRegistro()
    {
        return view("vistaRegistro");
    }

    // Guarda el usuario nuevo y va a iniciar sesión
    public function fnGuardar(Request $request)
    {
        $request->validate([
            "nmNombre" => "required",
            "nmEmail" => "required|email|unique:TUsuarios,_email",
            "nmClave" => "required|min:6"
        ], [
            "nmNombre.required" => "Escribí tu nombre",
            "nmEmail.required" => "Escribí tu email",
            "nmEmail.email" => "El email no es válido",
            "nmEmail.unique" => "Ese email ya está registrado",
            "nmClave.required" => "Escribí una contraseña",
            "nmClave.min" => "La contraseña debe tener al menos 6 caracteres"
        ]);

        $form = (object)$request->all();

        // La contraseña se guarda encriptada
        TUsuarios::create([
            "_nombre" => $form->nmNombre,
            "_email" => $form->nmEmail,
            "_clave" => password_hash($form->nmClave, PASSWORD_DEFAULT)
        ]);

        return redirect("/usuarios/login")->with("mensaje", "Usuario creado. Ya podés iniciar sesión");
    }

    // Muestra el formulario para iniciar sesión
    public function fnLogin()
    {
        return view("vistaLogin");
    }

    // Revisa el email y la contraseña, y abre la sesión
    public function fnIniciar(Request $request)
    {
        $request->validate([
            "nmEmail" => "required",
            "nmClave" => "required"
        ]);

        $form = (object)$request->all();

        // Busco el usuario que tenga ese email
        $usuario = TUsuarios::all()->where("_email", $form->nmEmail)->first();

        // Si existe y la contraseña coincide, guardo sus datos en la sesión
        if ($usuario && password_verify($form->nmClave, $usuario->_clave)) {
            session([
                "idUsuario" => $usuario->_id,
                "nombreUsuario" => $usuario->_nombre
            ]);

            return redirect("/servicios/todos");
        }

        return redirect("/usuarios/login")->with("error", "Email o contraseña incorrectos");
    }

    // Cierra la sesión y vuelve al listado
    public function fnSalir()
    {
        session()->flush();

        return redirect("/servicios/todos");
    }
}