@extends("layouts.sitio")

@section("acaVaElMain")

{{-- Banda oscura con el título --}}
<div class="portada">
    <div class="contenedor">
        <h1>Solicitudes</h1>
        <p>Servicios que pidieron los clientes</p>
    </div>
</div>

<div class="contenedor principal">
    <table>
        <tr>
            <th>Servicio</th>
            <th>Cliente</th>
            <th>Mensaje</th>
            <th>Estado</th>
        </tr>
        @forelse ($lista as $contratacion)
            <tr>
                <td>{{ $contratacion->servicio }}</td>
                <td>{{ $contratacion->cliente }}</td>
                <td>{{ $contratacion->_mensaje }}</td>
                <td>{{ $contratacion->_estado }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="vacio">Todavía no hay solicitudes.</td>
            </tr>
        @endforelse
    </table>
</div>

@endsection