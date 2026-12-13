@extends("layouts.sitio")

@section("acaVaElMain")

{{-- Banda oscura con el título --}}
<div class="portada">
    <div class="contenedor">
        <h1>Editar servicio</h1>
        <p>Cambiá los datos de tu publicación</p>
    </div>
</div>

<div class="contenedor principal">
    <form class="formulario" method="POST" action="/servicios/editando">
        @csrf

        {{-- Guarda cuál servicio se está editando --}}
        <input type="hidden" name="nmId" value="{{ $servicio->_id }}">

        <label>Categoría</label>
        <select name="nmIdCategoria" required>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->_id }}" @if ($categoria->_id == $servicio->_idCategoria) selected @endif>
                    {{ $categoria->_nombre }}
                </option>
            @endforeach
        </select>

        <label>Título</label>
        <input type="text" name="nmTitulo" value="{{ $servicio->_titulo }}" required>

        <label>Descripción</label>
        <textarea name="nmDescripcion" rows="4">{{ $servicio->_descripcion }}</textarea>

        <label>Precio</label>
        <input type="number" name="nmPrecio" min="0" value="{{ $servicio->_precio }}" required>

        <button class="boton" type="submit">Guardar cambios</button>
    </form>
</div>

@endsection