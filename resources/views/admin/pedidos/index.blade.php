@extends('layouts.admin')
@section('title', 'Administración de Pedidos')
@section('content')

<div class="container mx-auto py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">
            Administración de Pedidos
        </h1>
    </div>
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-5">
            {{ session('success') }}
        </div>
    @endif
    <form
        method="GET"
        action="{{ route('admin.pedidos.index') }}"
        class="mb-6">

        <div class="flex gap-3 items-center flex-wrap">

            <input
                type="text"
                name="buscar"
                value="{{ $buscar }}"
                placeholder="Buscar por código o cliente..."
                class="border rounded-lg px-4 py-2 w-80">

            <select
                name="estado"
                class="border rounded-lg pl-4 pr-8 py-2 bg-white">

                <option value="">Todos los estados</option>

                <option value="pendiente"
                    @selected($estado=='pendiente')>
                    Pendiente
                </option>

                <option value="preparando"
                    @selected($estado=='preparando')>
                    Preparando
                </option>

                <option value="entregado"
                    @selected($estado=='entregado')>
                    Entregado
                </option>

                <option value="cancelado"
                    @selected($estado=='cancelado')>
                    Cancelado
                </option>

            </select>

            <button
                type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                Buscar
            </button>

            <a
                href="{{ route('admin.pedidos.index') }}"
                class="bg-gray-600 text-white px-5 py-2 rounded hover:bg-gray-700">
                Limpiar
            </a>

        </div>

    </form>
    <div class="overflow-x-auto">
        <table class="w-full bg-white rounded-xl shadow">
            <thead class="bg-red-700 text-white">
                <tr>
                    <th class="p-4 text-left">
                        Código
                    </th>
                    <th class="text-left">
                        Cliente
                    </th>
                    <th class="text-center">
                        Total
                    </th>
                    <th class="text-center">
                        Estado
                    </th>
                    <th class="text-center">
                        Fecha
                    </th>
                    <th class="text-center">
                        Acciones
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($pedidos as $pedido)
                    <tr class="border-b hover:bg-orange-50 transition">
                        <td class="p-4">
                            {{ $pedido->codigo_pedido }}
                        </td>
                        <td>
                            {{ $pedido->user->name }}
                        </td>
                        <td class="text-center">
                            S/. {{ number_format($pedido->total,2) }}
                        </td>
                        <td class="text-center">
                            @switch($pedido->estado)
                                @case('pendiente')
                                    <span class="bg-yellow-200 text-yellow-800 px-3 py-1 rounded-full text-sm">
                                        Pendiente
                                    </span>
                                    @break
                                @case('preparando')
                                    <span class="bg-blue-200 text-blue-800 px-3 py-1 rounded-full text-sm">
                                        Preparando
                                    </span>
                                    @break
                                @case('entregado')
                                    <span class="bg-green-200 text-green-800 px-3 py-1 rounded-full text-sm">
                                        Entregado
                                    </span>
                                    @break
                                @case('cancelado')
                                    <span class="bg-red-200 text-red-800 px-3 py-1 rounded-full text-sm">
                                        Cancelado
                                    </span>
                                    @break
                            @endswitch
                        </td>
                        <td class="text-center">
                            {{ $pedido->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td>
                            <div class="flex justify-center">
                                <a
                                    href="{{ route('admin.pedidos.show', $pedido) }}"
                                    class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                                    Ver
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-8 text-gray-500">
                            No existen pedidos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">
        {{ $pedidos->links() }}
    </div>
</div>
@endsection