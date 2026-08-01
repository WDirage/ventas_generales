<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'The Restaurant')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-stone-50">

    <!-- Barra superior -->

    <nav class="bg-red-700 shadow-lg">

        <div class="max-w-7xl mx-auto">

            <div class="flex justify-between items-center py-4 px-6">

                <h1 class="text-3xl font-bold text-yellow-300">
                    🍽 The Restaurant
                </h1>

                <div class="space-x-8 text-white">

                    <a href="/" class="hover:text-yellow-300">Inicio</a>

                    <a href="#">Menú</a>

                    <a href="#">Reserva</a>

                    <a href="#">Contáctanos</a>

                    <a href="#">Sobre Nosotros</a>

                    <a href="{{ route('login') }}"
                        class="bg-yellow-400 text-black px-4 py-2 rounded hover:bg-yellow-300">

                        Iniciar sesión

                    </a>

                </div>

            </div>

        </div>

    </nav>

    <main>

        @yield('content')

    </main>

    <footer class="bg-gray-900 text-white mt-20">

        <div class="max-w-7xl mx-auto py-8 text-center">

            <h2 class="text-xl font-bold">
                The Restaurant
            </h2>

            <p>
                Lima, Perú
            </p>

            <p>
                Teléfono: (01) 555-1234
            </p>

            <p class="mt-3 text-gray-400">

                © {{ date('Y') }}

            </p>

        </div>

    </footer>

</body>

</html>