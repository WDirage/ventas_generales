<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'The Restaurant')</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-r from-red-700 to-orange-500">
<div class="min-h-screen flex items-center justify-center px-6 py-10">
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden w-full max-w-6xl grid lg:grid-cols-2">

        <!-- Panel izquierdo -->

        <div class="hidden lg:flex flex-col justify-center items-center bg-red-700 text-white p-12">
            <div class="text-7xl mb-6">
                🍽
            </div>

            <h1 class="text-5xl font-extrabold mb-6">
                The Restaurant
            </h1>

            <p class="text-xl text-center leading-9">

                Bienvenido al sistema del restaurante.
                <br><br>
                Realiza pedidos, consulta tu historial y disfruta
                de una experiencia moderna y rápida.
            </p>
        </div>

        <!-- Formulario -->

        <div class="p-10 lg:p-14">
            @yield('content')
        </div>
    </div>
</div>
</body>

</html>