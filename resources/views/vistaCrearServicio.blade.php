@extends("layouts.sitio")

@section("acaVaElMain")

{{-- Banda oscura con el título --}}
<div class="portada">
    <div class="contenedor">
        <h1>Publicar un servicio</h1>
        <p>Completá los datos para ofrecer tu servicio</p>
    </div>
</div>

<div class="contenedor principal">
    <form class="formulario" method="POST" action="/servicios/creando">
        @csrf

        <label>Prestador</label>
        <select name="nmIdPrestador" required>
            @foreach ($prestadores as $prestador)
                <option value="{{ $prestador->_id }}">{{ $prestador->_nombre }}</option>
            @endforeach
        </select>

        <label>Categoría</label>
        <select name="nmIdCategoria" required>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->_id }}">{{ $categoria->_nombre }}</option>
            @endforeach
        </select>

        <label>Título</label>
        <input type="text" name="nmTitulo" required>

        <label>Descripción</label>
        <textarea name="nmDescripcion" rows="4"></textarea>

        <label>Precio</label>
        <input type="number" name="nmPrecio" min="0" required>

        <button class="boton" type="submit">Publicar</button>
    </form>
</div>

@endsection