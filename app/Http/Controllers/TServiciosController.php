<?php

namespace App\Http\Controllers;

use App\Models\TServicios;
use App\Models\TCategorias;
use App\Models\TUsuarios;
use App\Models\TContrataciones;
use Illuminate\Http\Request;

class TServiciosController extends Controller
{
    // Muestra todos los servicios
    public function fnVerTodos()
    {
        $servicios = TServicios::all();
        $this->fnAgregarNombres($servicios);

        return view("vistaServicios", [
            "lista" => $servicios,
            "categorias" => TCategorias::all(),
            "elegida" => ""
        ]);
    }

    // Muestra solo los servicios de la categoría elegida
    public function fnBuscar(Request $request)
    {
        $form = (object)$request->all();

        $servicios = TServicios::all();

        // Si se eligió una categoría, dejo solo los servicios de esa categoría
        if ($form->nmCategoria != "") {
            $servicios = $servicios->where("_idCategoria", $form->nmCategoria);
        }

        $this->fnAgregarNombres($servicios);

        return view("vistaServicios", [
            "lista" => $servicios,
            "categorias" => TCategorias::all(),
            "elegida" => $form->nmCategoria
        ]);
    }

    // A cada servicio le agrega el nombre de su categoría y de su prestador
    private function fnAgregarNombres($servicios)
    {
        foreach ($servicios as $servicio) {
            $servicio->categoria = TCategorias::find($servicio->_idCategoria)->_nombre;
            $servicio->prestador = TUsuarios::find($servicio->_idPrestador)->_nombre;
        }
    }

    // Muestra el formulario para publicar un servicio
    public function fnCrear()
    {
        // Para publicar hay que haber iniciado sesión
        if (!session("idUsuario")) {
            return redirect("/usuarios/login")->with("mensaje", "Iniciá sesión para publicar un servicio");
        }

        return view("vistaCrearServicio", [
            "categorias" => TCategorias::all()
        ]);
    }

    // Guarda el servicio nuevo y vuelve al listado
    public function fnGuardar(Request $request)
    {
        if (!session("idUsuario")) {
            return redirect("/usuarios/login")->with("mensaje", "Iniciá sesión para publicar un servicio");
        }

        $request->validate([
            "nmIdCategoria" => "required",
            "nmTitulo" => "required",
            "nmPrecio" => "required|numeric"
        ]);

        $form = (object)$request->all();

        // El prestador es el usuario que tiene la sesión iniciada
        TServicios::create([
            "_idPrestador" => session("idUsuario"),
            "_idCategoria" => $form->nmIdCategoria,
            "_titulo" => $form->nmTitulo,
            "_descripcion" => $form->nmDescripcion,
            "_precio" => $form->nmPrecio
        ]);

        return redirect("/servicios/todos");
    }

    // Muestra el formulario para editar un servicio
    public function fnEditar(string $id)
    {
        if (!session("idUsuario")) {
            return redirect("/usuarios/login")->with("mensaje", "Iniciá sesión para editar tus servicios");
        }

        $servicio = TServicios::find($id);

        // Solo el que publicó el servicio lo puede editar
        if ($servicio->_idPrestador != session("idUsuario")) {
            return redirect("/servicios/todos")->with("error", "Solo podés editar tus propios servicios");
        }

        return view("vistaEditarServicio", [
            "servicio" => $servicio,
            "categorias" => TCategorias::all()
        ]);
    }

    // Guarda los cambios del servicio y vuelve al listado
    public function fnActualizar(Request $request)
    {
        if (!session("idUsuario")) {
            return redirect("/usuarios/login")->with("mensaje", "Iniciá sesión para editar tus servicios");
        }

        $request->validate([
            "nmId" => "required",
            "nmIdCategoria" => "required",
            "nmTitulo" => "required",
            "nmPrecio" => "required|numeric"
        ]);

        $form = (object)$request->all();

        $servicio = TServicios::find($form->nmId);

        // Solo el que publicó el servicio lo puede cambiar
        if ($servicio->_idPrestador != session("idUsuario")) {
            return redirect("/servicios/todos")->with("error", "Solo podés editar tus propios servicios");
        }

        // Le cambio los datos y lo guardo
        $servicio->_idCategoria = $form->nmIdCategoria;
        $servicio->_titulo = $form->nmTitulo;
        $servicio->_descripcion = $form->nmDescripcion;
        $servicio->_precio = $form->nmPrecio;
        $servicio->save();

        return redirect("/servicios/todos");
    }

    // Borra el servicio y vuelve al listado
    public function fnBorrar(string $id)
    {
        if (!session("idUsuario")) {
            return redirect("/usuarios/login")->with("mensaje", "Iniciá sesión para borrar tus servicios");
        }

        $servicio = TServicios::find($id);

        // Solo el que publicó el servicio lo puede borrar
        if ($servicio->_idPrestador != session("idUsuario")) {
            return redirect("/servicios/todos")->with("error", "Solo podés borrar tus propios servicios");
        }

        // Primero borro las solicitudes de ese servicio, si tiene
        $solicitudes = TContrataciones::all()->where("_idServicio", $id);
        foreach ($solicitudes as $solicitud) {
            $solicitud->delete();
        }

        $servicio->delete();

        return redirect("/servicios/todos");
    }
}