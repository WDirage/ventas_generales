@extends('layouts.admin')
@section('title','Reportes')
@section('content')

<div class="container mx-auto py-10">
    <h1 class="text-4xl font-bold mb-8">
        Reportes del Restaurante
    </h1>

    <div class="flex justify-end mb-6">
        <a href="{{ route('admin.reportes.pdf') }}"
           class="bg-red-700 text-white px-5 py-3 rounded-lg hover:bg-red-800 transition">
            Descargar PDF
        </a>
    </div>

    {{-- Platillos más vendidos --}}
    <div class="bg-white rounded-xl shadow mb-8">
        <div class="bg-red-700 text-white px-6 py-4 rounded-t-xl">
            <h2 class="text-xl font-bold">
                Platillos más vendidos
            </h2>
        </div>

        <table class="w-full">
            <thead>
                <tr class="border-b bg-gray-100">
                    <th class="p-3 text-left">Platillo</th>
                    <th class="p-3 text-center">Cantidad Vendida</th>
                </tr>
            </thead>
            <tbody>
                @forelse($platillosMasVendidos as $platillo)
                <tr class="border-b hover:bg-orange-50">
                    <td class="p-3">
                        {{ $platillo->platillo->nombre }}
                    </td>
                    <td class="text-center">
                        {{ $platillo->vendidos }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="p-4 text-center">
                        No existen ventas registradas.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Clientes frecuentes --}}
    <div class="bg-white rounded-xl shadow mb-8">
        <div class="bg-blue-700 text-white px-6 py-4 rounded-t-xl">
            <h2 class="text-xl font-bold">
                Clientes con más pedidos
            </h2>
        </div>

        <table class="w-full">
            <thead>
                <tr class="border-b bg-gray-100">
                    <th class="p-3 text-left">Cliente</th>
                    <th class="p-3 text-left">Correo</th>
                    <th class="p-3 text-center">Pedidos</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clientesFrecuentes as $cliente)
                <tr class="border-b hover:bg-orange-50">
                    <td class="p-3">
                        {{ $cliente->user->name }}
                    </td>
                    <td>
                        {{ $cliente->user->email }}
                    </td>
                    <td class="text-center">
                        {{ $cliente->pedidos }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center p-4">
                        No existen pedidos registrados.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Stock bajo --}}
    <div class="bg-white rounded-xl shadow">
        <div class="bg-yellow-600 text-white px-6 py-4 rounded-t-xl">
            <h2 class="text-xl font-bold">
                Platillos con Stock Bajo
            </h2>
        </div>
        <table class="w-full">
            <thead>
                <tr class="border-b bg-gray-100">
                    <th class="p-3 text-left">Platillo</th>
                    <th class="text-center">
                        Stock
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($stockBajo as $platillo)
                <tr class="border-b hover:bg-orange-50">
                    <td class="p-3">
                        {{ $platillo->nombre }}
                    </td>
                    <td class="text-center">
                        {{ $platillo->stock }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="text-center p-4">
                        No existen platillos con stock bajo.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection