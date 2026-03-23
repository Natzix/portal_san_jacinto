<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Portal San Jacinto</title>
    <link rel="stylesheet" href="style.css">
    @vite('resources/css/app.css')
</head>
<body>

<!-- NAVBAR -->

<div class="navbar">

    <div class="logo">
        Portal San Jacinto
    </div>

    <div class="menu">
        <a href="/">Inicio</a>
        <a href="#">Buscar chamba</a>
        <a href="#">Publicar empleo</a>
        <a href="/about">Acerca</a>
        <a href="#">Registrarse</a>
        <a href="#">Ingresar</a>
    </div>

</div>

<!-- HERO -->
    {{ $slot }}
<!-- ABOUT -->

</body>
</html>