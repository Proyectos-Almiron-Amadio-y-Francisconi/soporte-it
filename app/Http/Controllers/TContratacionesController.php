<?php

namespace App\Http\Controllers;

use App\Models\TContrataciones;
use App\Models\TServicios;
use App\Models\TUsuarios;
use Illuminate\Http\Request;

class TContratacionesController extends Controller
{
    // Muestra todas las solicitudes
    public function index()
    {
        $contrataciones = TContrataciones::all();

        // A cada solicitud le agrego el título del servicio y el nombre del cliente
        foreach ($contrataciones as $contratacion) {
            $contratacion->servicio = TServicios::find($contratacion->_idServicio)->_titulo;
            $contratacion->cliente = TUsuarios::find($contratacion->_idCliente)->_nombre;
        }

        return view("vistaContrataciones", ["lista" => $contrataciones]);
    }

    // Muestra el formulario para solicitar un servicio
    public function create(string $id)
    {
        // Solo los usuarios con rol cliente pueden solicitar
        $clientes = TUsuarios::all()->where("_rol", "cliente");

        return view("vistaCrearContratacion", [
            "servicio" => TServicios::find($id),
            "clientes" => $clientes
        ]);
    }

    // Guarda la solicitud y va al listado de solicitudes
    public function store(Request $request)
    {
        $request->validate([
            "nmIdServicio" => "required",
            "nmIdCliente" => "required"
        ]);

        $form = (object)$request->all();

        TContrataciones::create([
            "_idServicio" => $form->nmIdServicio,
            "_idCliente" => $form->nmIdCliente,
            "_estado" => "pendiente",
            "_mensaje" => $form->nmMensaje
        ]);

        return redirect("/contrataciones/todas");
    }

    // Estos métodos no se usan en este proyecto
    public function show(string $id)
    {
    }

    public function edit(string $id)
    {
    }

    public function update(Request $request, string $id)
    {
    }

    public function destroy(string $id)
    {
    }
}