@extends("layouts.sitio")

@section("acaVaElMain")

{{-- Banda oscura con el título --}}
<div class="portada">
    <div class="contenedor">
        <h1>Solicitar un servicio</h1>
        <p>{{ $servicio->_titulo }} - ${{ number_format($servicio->_precio, 0, ",", ".") }}</p>
    </div>
</div>

<div class="contenedor principal">
    <form class="formulario" method="POST" action="/contrataciones/creando">
        @csrf

        {{-- Guarda cuál servicio se está solicitando --}}
        <input type="hidden" name="nmIdServicio" value="{{ $servicio->_id }}">

        <label>Cliente</label>
        <select name="nmIdCliente" required>
            @foreach ($clientes as $cliente)
                <option value="{{ $cliente->_id }}">{{ $cliente->_nombre }}</option>
            @endforeach
        </select>

        <label>Mensaje para el prestador</label>
        <textarea name="nmMensaje" rows="4"></textarea>

        <button class="boton" type="submit">Enviar solicitud</button>
    </form>
</div>

@endsection