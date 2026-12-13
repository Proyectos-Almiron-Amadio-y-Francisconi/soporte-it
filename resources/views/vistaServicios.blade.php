@extends("layouts.sitio")

@section("acaVaElMain")

{{-- Banda oscura con el título --}}
<div class="portada">
    <div class="contenedor">
        <h1>Servicios informáticos</h1>
        <p>Encontrá técnicos para reparar y configurar tus equipos</p>
    </div>
</div>

<div class="contenedor principal">

    {{-- Filtro por categoría --}}
    <form class="filtro" method="POST" action="/servicios/filtrar">
        @csrf
        <label>Categoría:</label>
        <select name="nmCategoria">
            <option value="">Todas</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->_id }}" @if ($categoria->_id == $elegida) selected @endif>
                    {{ $categoria->_nombre }}
                </option>
            @endforeach
        </select>
        <button class="boton" type="submit">Filtrar</button>
    </form>

    <div class="lista">
        @forelse ($lista as $servicio)
            <div class="tarjeta">
                <span class="categoria">{{ $servicio->categoria }}</span>
                <h3>{{ $servicio->_titulo }}</h3>
                <p>{{ $servicio->_descripcion }}</p>
                <p>Lo ofrece: {{ $servicio->prestador }}</p>
                <span class="precio">${{ number_format($servicio->_precio, 0, ",", ".") }}</span>

                <div class="acciones">
                    <a class="boton" href="/contrataciones/agregar/{{ $servicio->_id }}">Solicitar</a>
                    <a class="boton boton-gris" href="/servicios/editar/{{ $servicio->_id }}">Editar</a>

                    {{-- El borrado va por POST, con una pregunta antes de borrar --}}
                    <form method="POST" action="/servicios/borrar/{{ $servicio->_id }}">
                        @csrf
                        <button class="boton boton-rojo" type="submit" onclick="return confirm('¿Borrar este servicio?')">Borrar</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="vacio">No hay servicios en esta categoría.</p>
        @endforelse
    </div>
</div>

@endsection