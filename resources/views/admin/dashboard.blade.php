@extends('layouts.admin')

@section('title','Dashboard')

@section('content')

<h2 class="text-3xl font-bold mb-8">
    Resumen General
</h2>

<!-- Primera cuadrícula (Resumen General) -->
<div class="grid grid-cols-4 gap-6">

    <div class="bg-white rounded-xl shadow p-6 border-l-8 border-red-600">
        <p class="text-gray-500">Platillos</p>
        <h2 class="text-5xl font-bold mt-4">
            {{ $platillos }}
        </h2>
    </div>

    <div class="bg-white rounded-xl shadow p-6 border-l-8 border-orange-500">
        <p class="text-gray-500">Pedidos</p>
        <h2 class="text-5xl font-bold mt-4">
            {{ $pedidos }}
        </h2>
    </div>

    <div class="bg-white rounded-xl shadow p-6 border-l-8 border-yellow-500">
        <p class="text-gray-500">Reservas</p>
        <h2 class="text-5xl font-bold mt-4">
            {{ $reservas }}
        </h2>
    </div>

    <div class="bg-white rounded-xl shadow p-6 border-l-8 border-green-600">
        <p class="text-gray-500">Usuarios</p>
        <h2 class="text-5xl font-bold mt-4">
            {{ $usuarios }}
        </h2>
    </div>

</div>

<!-- Nueva cuadrícula de métricas (Estados, Ventas y Stock) -->
<div class="grid grid-cols-5 gap-6 mt-8">

    <div class="bg-yellow-500 text-white rounded-lg p-6 shadow">
        <h2 class="text-lg">
            Pendientes
        </h2>
        <p class="text-3xl font-bold mt-2">
            {{ $pendientes }}
        </p>
    </div>

    <div class="bg-green-600 text-white rounded-lg p-6 shadow">
        <h2 class="text-lg">
            Entregados
        </h2>
        <p class="text-3xl font-bold mt-2">
            {{ $entregados }}
        </p>
    </div>

    <div class="bg-blue-600 text-white rounded-lg p-6 shadow">
        <h2 class="text-lg">
            Ventas Hoy
        </h2>
        <p class="text-2xl font-bold mt-2">
            S/. {{ number_format($ventasHoy,2) }}
        </p>
    </div>

    <div class="bg-purple-600 text-white rounded-lg p-6 shadow">
        <h2 class="text-lg">
            Ventas Mes
        </h2>
        <p class="text-2xl font-bold mt-2">
            S/. {{ number_format($ventasMes,2) }}
        </p>
    </div>

    <div class="bg-red-600 text-white rounded-lg p-6 shadow">
        <h2 class="text-lg">
            Stock Bajo
        </h2>
        <p class="text-3xl font-bold mt-2">
            {{ $stockBajo }}
        </p>
    </div>

</div>

<div class="grid grid-cols-2 gap-8 mt-10">

    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-xl font-bold mb-4">
            Accesos rápidos
        </h3>
        <div class="flex flex-col gap-3">
            <a href="{{ route('admin.platillos.index') }}"
               class="bg-red-600 text-white px-4 py-3 rounded hover:bg-red-700 transition">
                Gestionar Platillos
            </a>

            <a href="{{ route('admin.pedidos.index') }}"
               class="bg-orange-500 text-white px-4 py-3 rounded hover:bg-orange-600 transition">
                Gestionar Pedidos
            </a>

            <a href="#"
               class="bg-yellow-500 text-white px-4 py-3 rounded hover:bg-yellow-600 transition">
                Gestionar Reservas
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-xl font-bold mb-4">
            Estado del sistema
        </h3>
        <ul class="space-y-3">
            <li>✔ Laravel 12</li>
            <li>✔ Login funcionando</li>
            <li>✔ Middleware</li>
            <li>✔ CRUD Platillos</li>
            <li>✔ Base de datos conectada</li>
        </ul>
    </div>

</div>

@endsection