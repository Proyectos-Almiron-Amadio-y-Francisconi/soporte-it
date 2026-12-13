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
    public function index()
    {
        $servicios = TServicios::all();
        $this->agregarNombres($servicios);

        return view("vistaServicios", [
            "lista" => $servicios,
            "categorias" => TCategorias::all(),
            "elegida" => ""
        ]);
    }

    // Muestra solo los servicios de la categoría elegida
    public function buscar(Request $request)
    {
        $form = (object)$request->all();

        $servicios = TServicios::all();

        // Si se eligió una categoría, dejo solo los servicios de esa categoría
        if ($form->nmCategoria != "") {
            $servicios = $servicios->where("_idCategoria", $form->nmCategoria);
        }

        $this->agregarNombres($servicios);

        return view("vistaServicios", [
            "lista" => $servicios,
            "categorias" => TCategorias::all(),
            "elegida" => $form->nmCategoria
        ]);
    }

    // A cada servicio le agrega el nombre de su categoría y de su prestador
    private function agregarNombres($servicios)
    {
        foreach ($servicios as $servicio) {
            $servicio->categoria = TCategorias::find($servicio->_idCategoria)->_nombre;
            $servicio->prestador = TUsuarios::find($servicio->_idPrestador)->_nombre;
        }
    }

    // Muestra el formulario para publicar un servicio
    public function create()
    {
        // Solo los usuarios con rol prestador pueden publicar
        $prestadores = TUsuarios::all()->where("_rol", "prestador");

        return view("vistaCrearServicio", [
            "categorias" => TCategorias::all(),
            "prestadores" => $prestadores
        ]);
    }

    // Guarda el servicio nuevo y vuelve al listado
    public function store(Request $request)
    {
        $request->validate([
            "nmIdPrestador" => "required",
            "nmIdCategoria" => "required",
            "nmTitulo" => "required",
            "nmPrecio" => "required|numeric"
        ]);

        $form = (object)$request->all();

        TServicios::create([
            "_idPrestador" => $form->nmIdPrestador,
            "_idCategoria" => $form->nmIdCategoria,
            "_titulo" => $form->nmTitulo,
            "_descripcion" => $form->nmDescripcion,
            "_precio" => $form->nmPrecio
        ]);

        return redirect("/servicios/todos");
    }

    // Muestra el formulario para editar un servicio
    public function edit(string $id)
    {
        return view("vistaEditarServicio", [
            "servicio" => TServicios::find($id),
            "categorias" => TCategorias::all()
        ]);
    }

    // Guarda los cambios del servicio y vuelve al listado
    public function update(Request $request)
    {
        $request->validate([
            "nmId" => "required",
            "nmIdCategoria" => "required",
            "nmTitulo" => "required",
            "nmPrecio" => "required|numeric"
        ]);

        $form = (object)$request->all();

        // Busco el servicio, le cambio los datos y lo guardo
        $servicio = TServicios::find($form->nmId);
        $servicio->_idCategoria = $form->nmIdCategoria;
        $servicio->_titulo = $form->nmTitulo;
        $servicio->_descripcion = $form->nmDescripcion;
        $servicio->_precio = $form->nmPrecio;
        $servicio->save();

        return redirect("/servicios/todos");
    }

    // Borra el servicio y vuelve al listado
    public function destroy(string $id)
    {
        // Primero borro las solicitudes de ese servicio, si tiene
        $solicitudes = TContrataciones::all()->where("_idServicio", $id);
        foreach ($solicitudes as $solicitud) {
            $solicitud->delete();
        }

        TServicios::find($id)->delete();

        return redirect("/servicios/todos");
    }

    // Este método se completa más adelante
    public function show(string $id)
    {
    }
}