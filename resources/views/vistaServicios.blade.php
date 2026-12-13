@extends("layouts.sitio")

@section("contenido")

{{-- Banda oscura con el título --}}
<div class="portada">
    <div class="contenedor">
        <h1>Servicios informáticos</h1>
        <p>Encontrá técnicos para reparar y configurar tus equipos</p>
    </div>
</div>

<div class="contenedor principal">
    <div class="lista">
        @forelse ($lista as $servicio)
            <div class="tarjeta">
                <span class="categoria">{{ $servicio->categoria }}</span>
                <h3>{{ $servicio->_titulo }}</h3>
                <p>{{ $servicio->_descripcion }}</p>
                <p>Lo ofrece: {{ $servicio->prestador }}</p>
                <span class="precio">${{ number_format($servicio->_precio, 0, ",", ".") }}</span>
            </div>
        @empty
            <p class="vacio">Todavía no hay servicios publicados.</p>
        @endforelse
    </div>
</div>

@endsection