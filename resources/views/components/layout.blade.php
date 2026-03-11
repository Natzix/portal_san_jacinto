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
        <a href="#">Inicio</a>
        <a href="#">Buscar empleos</a>
        <a href="#">Publicar trabajo</a>


        <a href="#">Mi cuenta</a>
    </div>

</div>



<!-- HERO -->



    {{ $slot }}

<!-- ABOUT -->

</body>
</html>