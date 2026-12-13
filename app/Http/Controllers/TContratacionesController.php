<?php

namespace App\Http\Controllers;

use App\Models\TContrataciones;
use App\Models\TServicios;
use App\Models\TUsuarios;
use Illuminate\Http\Request;

class TContratacionesController extends Controller
{
    // Muestra las solicitudes que hice yo y las que me hicieron a mí
    public function fnVerTodas()
    {
        // Para ver las solicitudes hay que haber iniciado sesión
        if (!session("idUsuario")) {
            return redirect("/usuarios/login")->with("mensaje", "Iniciá sesión para ver las solicitudes");
        }

        $contrataciones = TContrataciones::all();
        $lista = [];

        foreach ($contrataciones as $contratacion) {
            $servicio = TServicios::find($contratacion->_idServicio);

            // A cada solicitud le agrego los datos que necesita la vista
            $contratacion->servicio = $servicio->_titulo;
            $contratacion->idPrestador = $servicio->_idPrestador;
            $contratacion->prestador = TUsuarios::find($servicio->_idPrestador)->_nombre;
            $contratacion->cliente = TUsuarios::find($contratacion->_idCliente)->_nombre;

            // Me quedo solo con las que hice yo o las que me pidieron a mí
            if ($contratacion->_idCliente == session("idUsuario") || $contratacion->idPrestador == session("idUsuario")) {
                $lista[] = $contratacion;
            }
        }

        return view("vistaContrataciones", ["lista" => $lista]);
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

    // Cambia el estado de una solicitud: aceptar, rechazar o cancelar
    public function fnCambiarEstado(Request $request)
    {
        if (!session("idUsuario")) {
            return redirect("/usuarios/login")->with("mensaje", "Iniciá sesión para cambiar una solicitud");
        }

        $request->validate([
            "nmId" => "required",
            "nmEstado" => "required"
        ]);

        $form = (object)$request->all();

        $contratacion = TContrataciones::find($form->nmId);
        $servicio = TServicios::find($contratacion->_idServicio);

        // Solo se puede cambiar una solicitud que está pendiente
        if ($contratacion->_estado != "pendiente") {
            return redirect("/contrataciones/todas")->with("error", "Esa solicitud ya no está pendiente");
        }

        // El prestador puede aceptar o rechazar. El cliente puede cancelar.
        $permitido = false;

        if ($servicio->_idPrestador == session("idUsuario")) {
            if ($form->nmEstado == "aceptada" || $form->nmEstado == "rechazada") {
                $permitido = true;
            }
        }

        if ($contratacion->_idCliente == session("idUsuario")) {
            if ($form->nmEstado == "cancelada") {
                $permitido = true;
            }
        }

        if (!$permitido) {
            return redirect("/contrataciones/todas")->with("error", "No podés hacer eso con esta solicitud");
        }

        $contratacion->_estado = $form->nmEstado;
        $contratacion->save();

        return redirect("/contrataciones/todas")->with("mensaje", "La solicitud quedó " . $form->nmEstado);
    }
}