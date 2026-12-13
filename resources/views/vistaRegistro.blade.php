@extends("layouts.sitio")

@section("acaVaElMain")

{{-- Banda oscura con el título --}}
<div class="portada">
    <div class="contenedor">
        <h1>Registrarse</h1>
        <p>Creá tu usuario para publicar y solicitar servicios</p>
    </div>
</div>

<div class="contenedor principal">

    {{-- Si algún dato está mal, se muestra el primer error --}}
    @if($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    <form class="formulario" method="POST" action="/usuarios/registrando">
        @csrf

        <label>Nombre</label>
        <input type="text" name="nmNombre" required>

        <label>Email</label>
        <input type="email" name="nmEmail" required>

        <label>Contraseña (mínimo 6 caracteres)</label>
        <input type="password" name="nmClave" minlength="6" required>

        <button class="boton" type="submit">Registrarse</button>
    </form>

    <p>¿Ya tenés usuario? <a href="/usuarios/login">Iniciá sesión</a></p>
</div>

@endsection