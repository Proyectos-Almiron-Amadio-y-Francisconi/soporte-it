@extends("layouts.sitio")

@section("acaVaElMain")

{{-- Banda oscura con el título --}}
<div class="portada">
    <div class="contenedor">
        <h1>Crear un usuario</h1>
        <p>Completá los datos para sumarte a la plataforma</p>
    </div>
</div>

<div class="contenedor principal">
    <form class="formulario" method="POST" action="/usuarios/creando">
        @csrf

        <label>Nombre</label>
        <input type="text" name="nmNombre" required>

        <label>Email</label>
        <input type="email" name="nmEmail">

        <label>Rol</label>
        <select name="nmRol" required>
            <option value="cliente">Cliente</option>
            <option value="prestador">Prestador</option>
        </select>

        <button class="boton" type="submit">Crear usuario</button>
    </form>
</div>

@endsection