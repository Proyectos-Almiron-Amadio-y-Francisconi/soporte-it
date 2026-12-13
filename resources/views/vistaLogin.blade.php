@extends("layouts.sitio")

@section("acaVaElMain")

{{-- Banda oscura con el título --}}
<div class="portada">
    <div class="contenedor">
        <h1>Iniciar sesión</h1>
        <p>Entrá con tu usuario para publicar y solicitar servicios</p>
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

    @if($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    <form class="formulario" method="POST" action="/usuarios/iniciando">
        @csrf

        <label>Email</label>
        <input type="email" name="nmEmail" required>

        <label>Contraseña</label>
        <input type="password" name="nmClave" required>

        <button class="boton" type="submit">Iniciar sesión</button>
    </form>

    <p>¿No tenés usuario? <a href="/usuarios/registro">Registrate</a></p>
</div>

@endsection