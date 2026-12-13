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

        // A cada servicio le agrego el nombre de su categoría y de su prestador
        foreach ($servicios as $servicio) {
            $servicio->categoria = TCategorias::find($servicio->_idCategoria)->_nombre;
            $servicio->prestador = TUsuarios::find($servicio->_idPrestador)->_nombre;
        }

        return view("vistaServicios", ["lista" => $servicios]);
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