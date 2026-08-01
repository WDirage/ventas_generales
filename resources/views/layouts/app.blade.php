<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

</head>

<body class="bg-orange-50">

<nav class="bg-red-700 text-white shadow">

    <div class="container mx-auto flex justify-between p-5">

        <h1 class="text-2xl font-bold">
            The Restaurant
        </h1>

        <div class="space-x-6">

            <a href="/">Inicio</a>

            <a href="#">Menú</a>

            <a href="#">Reserva</a>

            <a href="#">Contáctanos</a>

            <a href="#">Sobre Nosotros</a>

        </div>

    </div>

</nav>

<main>

    @yield('content')

</main>

<footer class="bg-red-700 text-white mt-20">

    <div class="container mx-auto py-6 text-center">

        © {{ date('Y') }}

        The Restaurant

    </div>

</footer>

</body>

</html>