<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Soporte IT</title>
    <link rel="stylesheet" href="/css/estilos.css">
</head>
<body>

    {{-- Cabecera que se repite en todas las páginas --}}
    <header class="cabecera">
        <div class="contenedor barra">
            <a class="logo" href="/servicios/todos">Soporte IT</a>
            <nav class="menu">
                <a href="/servicios/todos">Servicios</a>
                <a href="/contrataciones/todas">Solicitudes</a>
                <a class="boton" href="/servicios/agregar">Publicar servicio</a>
            </nav>
        </div>
    </header>

    {{-- Acá cada página pone su contenido --}}
    @yield("acaVaElMain")

    <footer class="pie">
        <div class="contenedor">
            Soporte IT - Trabajo final de Portales y Comercio Electrónico
        </div>
    </footer>

</body>
</html>