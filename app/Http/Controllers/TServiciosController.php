<?php

namespace App\Http\Controllers;

use App\Models\TServicios;
use App\Models\TCategorias;
use App\Models\TUsuarios;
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

    // Los demás métodos se completan más adelante
    public function create()
    {
    }

    public function store(Request $request)
    {
    }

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