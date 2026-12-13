<?php

namespace App\Http\Controllers;

use App\Models\TContrataciones;
use App\Models\TServicios;
use App\Models\TUsuarios;
use Illuminate\Http\Request;

class TContratacionesController extends Controller
{
    // Muestra todas las solicitudes
    public function fnVerTodas()
    {
        // Para ver las solicitudes hay que haber iniciado sesión
        if (!session("idUsuario")) {
            return redirect("/usuarios/login")->with("mensaje", "Iniciá sesión para ver las solicitudes");
        }

        $contrataciones = TContrataciones::all();

        // A cada solicitud le agrego el título del servicio y el nombre del cliente
        foreach ($contrataciones as $contratacion) {
            $contratacion->servicio = TServicios::find($contratacion->_idServicio)->_titulo;
            $contratacion->cliente = TUsuarios::find($contratacion->_idCliente)->_nombre;
        }

        return view("vistaContrataciones", ["lista" => $contrataciones]);
    }

    // Muestra el formulario para solicitar un servicio
    public function fnCrear(string $id)
    {
        // Para solicitar hay que haber iniciado sesión
        if (!session("idUsuario")) {
            return redirect("/usuarios/login")->with("mensaje", "Iniciá sesión para solicitar un servicio");
        }

        $servicio = TServicios::find($id);

        // No se puede solicitar un servicio propio
        if ($servicio->_idPrestador == session("idUsuario")) {
            return redirect("/servicios/todos")->with("error", "No podés solicitar tu propio servicio");
        }

        return view("vistaCrearContratacion", ["servicio" => $servicio]);
    }

    // Guarda la solicitud y va al listado de solicitudes
    public function fnGuardar(Request $request)
    {
        if (!session("idUsuario")) {
            return redirect("/usuarios/login")->with("mensaje", "Iniciá sesión para solicitar un servicio");
        }

        $request->validate([
            "nmIdServicio" => "required"
        ]);

        $form = (object)$request->all();

        $servicio = TServicios::find($form->nmIdServicio);

        // No se puede solicitar un servicio propio
        if ($servicio->_idPrestador == session("idUsuario")) {
            return redirect("/servicios/todos")->with("error", "No podés solicitar tu propio servicio");
        }

        // El cliente es el usuario que tiene la sesión iniciada
        TContrataciones::create([
            "_idServicio" => $form->nmIdServicio,
            "_idCliente" => session("idUsuario"),
            "_estado" => "pendiente",
            "_mensaje" => $form->nmMensaje
        ]);

        return redirect("/contrataciones/todas")->with("mensaje", "Solicitud enviada");
    }
}