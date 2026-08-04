<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-orange-50">

<div class="flex min-h-screen">
    <aside class="w-64 bg-red-800 text-white">
        <div class="text-3xl font-bold p-6">
            🍽 The Restaurant
        </div>
        <nav class="flex flex-col">
            <a href="{{ route('admin.dashboard') }}"
               class="px-6 py-4 hover:bg-red-700 {{ request()->routeIs('admin.dashboard') ? 'bg-red-900' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.platillos.index') }}"
               class="px-6 py-4 hover:bg-red-700 {{ request()->routeIs('admin.platillos.*') ? 'bg-red-900' : '' }}">
                Platillos
            </a>
            <a href="{{ route('admin.pedidos.index') }}"
               class="px-6 py-4 hover:bg-red-700 {{ request()->routeIs('admin.pedidos.*') ? 'bg-red-900' : '' }}">
                Pedidos
            </a>
            <a href="#"
               class="px-6 py-4 hover:bg-red-700">
                Reservas
            </a>
            <a href="{{ route('admin.usuarios.index') }}"
               class="px-6 py-4 hover:bg-red-700 {{ request()->routeIs('admin.usuarios.*') ? 'bg-red-900' : '' }}">
                Usuarios
            </a>
            <a href="{{ route('admin.reportes.index') }}"
               class="px-6 py-4 hover:bg-red-700 {{ request()->routeIs('admin.reportes.*') ? 'bg-red-900' : '' }}">
                Reportes
            </a>
        </nav>
    </aside>

    <main class="flex-1 bg-orange-50">
        <header class="bg-white shadow">
            <div class="flex justify-between items-center px-8 py-5">
                <h1 class="text-3xl font-bold text-gray-800">
                    Panel de Administración
                </h1>
                <div class="flex items-center gap-4">
                    <span class="text-gray-700">
                        {{ Auth::user()->name }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
                            Cerrar sesión
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <div class="p-8">
            @if(session('success'))
            <div class="bg-green-100 border border-green-500 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="bg-red-100 border border-red-500 text-red-700 px-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

</body>
</html>