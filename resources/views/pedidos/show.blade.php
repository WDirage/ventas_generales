@extends('layouts.app')

@section('title','Detalle del Pedido')

@section('content')

<div class="container mx-auto py-10">

    <h1 class="text-4xl font-bold mb-8">

        Pedido {{ $pedido->codigo_pedido }}

    </h1>

    <div class="bg-white rounded shadow p-6 mb-8">

        <p>

            <strong>Estado:</strong>

            {{ ucfirst($pedido->estado) }}

        </p>

        <p>

            <strong>Total:</strong>

            S/. {{ number_format($pedido->total,2) }}

        </p>

        <p>

            <strong>Fecha:</strong>

            {{ $pedido->created_at->format('d/m/Y H:i') }}

        </p>

    </div>

    <table class="w-full bg-white rounded shadow">

        <thead class="bg-red-700 text-white">

        <tr>

            <th class="p-3">Platillo</th>

            <th>Cantidad</th>

            <th>Precio</th>

            <th>Subtotal</th>

        </tr>

        </thead>

        <tbody>

        @foreach($pedido->detalles as $detalle)

        <tr class="border-b">

            <td class="p-3">

                {{ $detalle->platillo->nombre }}

            </td>

            <td>

                {{ $detalle->cantidad }}

            </td>

            <td>

                S/. {{ number_format($detalle->precio_unitario,2) }}

            </td>

            <td>

                S/. {{ number_format($detalle->subtotal,2) }}

            </td>

        </tr>

        @endforeach

        </tbody>

    </table>

</div>

@endsection