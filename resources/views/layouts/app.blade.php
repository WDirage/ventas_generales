<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'The Restaurant')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-orange-50 min-h-screen flex flex-col">

    <!-- Barra de navegación -->
    <nav class="bg-red-700 shadow-lg">

        <div class="container mx-auto px-6">

            <div class="flex items-center justify-between h-20">

                <a href="{{ route('home') }}"
                   class="text-3xl font-bold text-white">

                    🍽 The Restaurant

                </a>

                <div class="flex items-center gap-6">

                    <a href="{{ route('home') }}"
                       class="text-white hover:text-yellow-300 transition">

                        Inicio

                    </a>

                    @auth

                        <a href="{{ route('carrito.index') }}"
                           class="text-white hover:text-yellow-300 transition">

                            Carrito

                        </a>

                        <a href="{{ route('pedidos.index') }}"
                           class="text-white hover:text-yellow-300 transition">

                            Mis pedidos

                        </a>

                        @if(auth()->user()->role == 'admin')

                            <a href="{{ route('admin.dashboard') }}"
                               class="text-white hover:text-yellow-300 transition">

                                Panel

                            </a>

                        @endif

                        <span class="text-white font-semibold">

                            {{ auth()->user()->name }}

                        </span>

                        <form
                            action="{{ route('logout') }}"
                            method="POST">

                            @csrf

                            <button
                                class="bg-white text-red-700 px-4 py-2 rounded-lg hover:bg-gray-100 transition">

                                Cerrar sesión

                            </button>

                        </form>

                    @else

                        <a href="{{ route('login') }}"
                           class="bg-white text-red-700 px-4 py-2 rounded-lg hover:bg-gray-100 transition">

                            Iniciar sesión

                        </a>

                        <a href="{{ route('register') }}"
                           class="bg-yellow-400 text-black px-4 py-2 rounded-lg hover:bg-yellow-300 transition">

                            Registrarse

                        </a>

                    @endauth

                </div>

            </div>

        </div>

    </nav>

    <!-- Contenido -->
    <main class="flex-1">

        @if(session('success'))

            <div class="container mx-auto mt-6">

                <div class="bg-green-100 border border-green-300 text-green-700 rounded-lg p-4">

                    {{ session('success') }}

                </div>

            </div>

        @endif

        @if(session('error'))

            <div class="container mx-auto mt-6">

                <div class="bg-red-100 border border-red-300 text-red-700 rounded-lg p-4">

                    {{ session('error') }}

                </div>

            </div>

        @endif

        @yield('content')

    </main>

    <!-- Footer -->
    <footer class="bg-red-700 text-white mt-16">

        <div class="container mx-auto py-6 text-center">

            © {{ date('Y') }} The Restaurant - Todos los derechos reservados.

        </div>

    </footer>

</body>

</html>