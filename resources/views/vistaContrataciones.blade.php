@extends("layouts.sitio")

@section("acaVaElMain")

{{-- Banda oscura con el título --}}
<div class="portada">
    <div class="contenedor">
        <h1>Solicitudes</h1>
        <p>Las que hiciste y las que te pidieron</p>
    </div>
</div>

<div class="contenedor principal">

    {{-- Avisos que llegan desde otras páginas --}}
    @if(session("mensaje"))
        <p class="aviso">{{ session("mensaje") }}</p>
    @endif

    @if(session("error"))
        <p class="error">{{ session("error") }}</p>
    @endif

    <table>
        <tr>
            <th>Servicio</th>
            <th>Cliente</th>
            <th>Prestador</th>
            <th>Mensaje</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        @forelse ($lista as $contratacion)
            <tr>
                <td>{{ $contratacion->servicio }}</td>
                <td>{{ $contratacion->cliente }}</td>
                <td>{{ $contratacion->prestador }}</td>
                <td>{{ $contratacion->_mensaje }}</td>
                <td>{{ $contratacion->_estado }}</td>
                <td>
                    {{-- Los botones aparecen solo si la solicitud está pendiente --}}
                    @if ($contratacion->_estado == "pendiente")
                        <div class="acciones">
                            @if (session("idUsuario") == $contratacion->idPrestador)
                                {{-- Si el servicio es mío, puedo aceptar o rechazar --}}
                                <form method="POST" action="/contrataciones/cambiando">
                                    @csrf
                                    <input type="hidden" name="nmId" value="{{ $contratacion->_id }}">
                                    <input type="hidden" name="nmEstado" value="aceptada">
                                    <button class="boton" type="submit">Aceptar</button>
                                </form>

                                <form method="POST" action="/contrataciones/cambiando">
                                    @csrf
                                    <input type="hidden" name="nmId" value="{{ $contratacion->_id }}">
                                    <input type="hidden" name="nmEstado" value="rechazada">
                                    <button class="boton boton-rojo" type="submit">Rechazar</button>
                                </form>
                            @else
                                {{-- Si la solicitud la hice yo, puedo cancelarla --}}
                                <form method="POST" action="/contrataciones/cambiando">
                                    @csrf
                                    <input type="hidden" name="nmId" value="{{ $contratacion->_id }}">
                                    <input type="hidden" name="nmEstado" value="cancelada">
                                    <button class="boton boton-gris" type="submit">Cancelar solicitud</button>
                                </form>
                            @endif
                        </div>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="vacio">Todavía no hay solicitudes.</td>
            </tr>
        @endforelse
    </table>
</div>

@endsection