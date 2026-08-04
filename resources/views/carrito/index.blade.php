@extends('layouts.app')
@section('title','Carrito')
@section('content')
<div class="container mx-auto py-10">
    <h1 class="text-4xl font-bold mb-8">
        Mi Carrito
    </h1>
    @if(count($carrito))
    <div class="overflow-x-auto rounded shadow">
    <table class="w-full min-w-[900px] bg-white">
        <thead class="bg-red-700 text-white">
        <tr>
            <th class="p-3 text-left">Platillo</th>
            <th class="p-3 text-center">Precio</th>
            <th class="p-3 text-center">Cantidad</th>
            <th class="p-3 text-center">Subtotal</th>
            <th class="p-3 text-center">Acciones</th>
        </tr>
        </thead>
        <tbody>
        @foreach($carrito as $item)
        <tr class="border-b">
            <td class="p-3 align-middle">
                {{ $item['nombre'] }}
            </td>
            <td class="p-3 text-center align-middle">
                S/. {{ number_format($item['precio'],2) }}
            </td>
            <td class="p-3 text-center align-middle">
                <div class="flex items-center justify-center gap-2">
                    <form
                        action="{{ route('carrito.disminuir') }}"
                        method="POST">

                        @csrf

                        <input
                            type="hidden"
                            name="platillo_id"
                            value="{{ $item['platillo_id'] }}">

                        <button
                            type="submit"
                            class="bg-red-600 text-white w-8 h-8 rounded hover:bg-red-700">
                            -
                        </button>
                    </form>
                    <span class="font-bold text-lg">
                        {{ $item['cantidad'] }}
                    </span>

                    <form
                        action="{{ route('carrito.aumentar') }}"
                        method="POST">
                        @csrf
                        <input
                            type="hidden"
                            name="platillo_id"
                            value="{{ $item['platillo_id'] }}">

                        <button
                            type="submit"
                            class="bg-green-600 text-white w-8 h-8 rounded hover:bg-green-700">
                            +
                        </button>

                    </form>

                </div>

            </td>

            <td class="p-3 text-center align-middle">

                S/. {{ number_format($item['subtotal'],2) }}

            </td>

            <td class="p-3 text-center align-middle">

            <form
                action="{{ route('carrito.eliminar') }}"
                method="POST">

                @csrf

                <input
                    type="hidden"
                    name="platillo_id"
                    value="{{ $item['platillo_id'] }}">

                <button
                    class="bg-red-600 text-white px-3 py-2 rounded hover:bg-red-700">

                    Eliminar

                </button>

            </form>

            </td>

        </tr>

        @endforeach

        </tbody>

    </table>

    </div>

    <div class="flex justify-between items-center mt-6">

        <form
            action="{{ route('carrito.vaciar') }}"
            method="POST">

            @csrf

            <button
                type="submit"
                class="bg-gray-700 text-white px-5 py-2 rounded hover:bg-gray-800">

                Vaciar carrito

            </button>

        </form>

        <h2 class="text-2xl font-bold">

            Total: S/. {{ number_format($total,2) }}

        </h2>

    </div>

    <form
        action="{{ route('carrito.confirmar') }}"
        method="POST"
        class="mt-8 bg-white shadow rounded-lg p-6">

        @csrf

        <div class="mb-4">

            <label class="font-semibold">

                Tipo de entrega

            </label>

            <select
                name="tipo_entrega"
                class="border rounded w-full p-2">

                <option value="delivery">

                    Delivery

                </option>

                <option value="recoger">

                    Recoger en el local

                </option>

            </select>

        </div>

        <div class="mb-4">

            <label class="flex items-center gap-2">

                <input
                    type="checkbox"
                    name="lleva_taper">

                Llevo taper

            </label>

        </div>

        <div class="mb-4">

            <label class="font-semibold">

                Observaciones

            </label>

            <textarea
                name="observaciones"
                rows="3"
                class="border rounded w-full p-2"></textarea>

        </div>

        <button
            type="submit"
            class="bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700">

            Confirmar pedido

        </button>

    </form>

    @else

        <p class="text-gray-600">

            El carrito está vacío.

        </p>

    @endif

</div>

@endsection
