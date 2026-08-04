@extends('layouts.admin')
@section('title', 'Detalle del Pedido')
@section('content')
<div class="container mx-auto py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">
            Pedido {{ $pedido->codigo_pedido }}
        </h1>
        <a
            href="{{ route('admin.pedidos.index') }}"
            class="bg-gray-600 text-white px-5 py-2 rounded hover:bg-gray-700">
            Volver
        </a>
    </div>

    <div class="grid grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-xl font-bold mb-4">
                Información del Cliente
            </h2>
            <p><strong>Nombre:</strong> {{ $pedido->user->name }}</p>
            <p><strong>Correo:</strong> {{ $pedido->user->email }}</p>
            <p><strong>DNI:</strong> {{ $pedido->user->dni }}</p>
            <p><strong>Teléfono:</strong> {{ $pedido->user->phone }}</p>
        </div>
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-xl font-bold mb-4">
                Información del Pedido
            </h2>
            <p>
                <strong>Estado:</strong>
                {{ ucfirst($pedido->estado) }}
            </p>
            <p>
                <strong>Entrega:</strong>
                {{ ucfirst($pedido->tipo_entrega) }}
            </p>
            <p>
                <strong>Lleva taper:</strong>
                {{ $pedido->lleva_taper ? 'Sí' : 'No' }}
            </p>
            <p>
                <strong>Observaciones:</strong>
                {{ $pedido->observaciones ?: 'Sin observaciones' }}
            </p>
            <p>
                <strong>Total:</strong>
                S/. {{ number_format($pedido->total,2) }}
            </p>
            <form action="{{ route('admin.pedidos.estado', $pedido) }}"
                  method="POST"
                  class="mt-6">

                @csrf
                @method('PATCH')

                <label class="block mb-2 font-semibold">
                    Cambiar estado
                </label>

                <div class="flex gap-4 items-center">
                    <select name="estado" class="border rounded-lg px-4 py-2">
                        <option value="pendiente" @selected($pedido->estado == 'pendiente')>
                            Pendiente
                        </option>
                        <option value="preparando" @selected($pedido->estado == 'preparando')>
                            Preparando
                        </option>
                        <option value="entregado" @selected($pedido->estado == 'entregado')>
                            Entregado
                        </option>
                        <option value="cancelado" @selected($pedido->estado == 'cancelado')>
                            Cancelado
                        </option>
                    </select>

                    <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                        Guardar cambios
                    </button>
                </div>

            </form>
        </div>

    </div>
    <table class="w-full bg-white rounded-xl shadow">
        <thead class="bg-red-700 text-white">
            <tr>
                <th class="p-4 text-left">
                    Platillo
                </th>
                <th class="text-center">
                    Cantidad
                </th>
                <th class="text-center">
                    Precio
                </th>
                <th class="text-center">
                    Subtotal
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach($pedido->detalles as $detalle)
            <tr class="border-b">
                <td class="p-4">
                    {{ $detalle->platillo->nombre }}
                </td>
                <td class="text-center">
                    {{ $detalle->cantidad }}
                </td>
                <td class="text-center">
                    S/. {{ number_format($detalle->precio_unitario,2) }}
                </td>
                <td class="text-center">
                    S/. {{ number_format($detalle->subtotal,2) }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection