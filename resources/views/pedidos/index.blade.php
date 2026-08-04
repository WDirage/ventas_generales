@extends('layouts.app')

@section('title','Mis Pedidos')

@section('content')

<div class="container mx-auto py-10">

    <h1 class="text-4xl font-bold mb-8">

        Mis Pedidos

    </h1>

    <table class="w-full bg-white shadow rounded">

        <thead class="bg-red-700 text-white">

        <tr>

            <th class="p-3">Código</th>
            <th>Total</th>
            <th>Estado</th>
            <th>Fecha</th>
            <th>Acciones</th>

        </tr>

        </thead>

        <tbody>

        @foreach($pedidos as $pedido)

        <tr class="border-b">

            <td class="p-3">

                {{ $pedido->codigo_pedido }}

            </td>

            <td>

                S/. {{ number_format($pedido->total,2) }}

            </td>

            <td>

                {{ ucfirst($pedido->estado) }}

            </td>

            <td>

                {{ $pedido->created_at->format('d/m/Y H:i') }}

            </td>
            <td>
                <a
                    href="{{ route('pedidos.show',$pedido) }}"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Ver detalle
                </a>
            </td>

        </tr>

        @endforeach

        </tbody>

    </table>

    <div class="mt-5">

        {{ $pedidos->links() }}

    </div>

</div>

@endsection