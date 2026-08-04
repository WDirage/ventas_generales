@extends('layouts.app')

@section('title','Nuevo Pedido')

@section('content')

<div class="container mx-auto py-10">

    <h1 class="text-4xl font-bold mb-8">

        Realizar Pedido

    </h1>

    <form action="{{ route('carrito.agregar') }}" method="POST">

        @csrf

        <div class="mb-5">

            <label class="block font-bold mb-2">

                Platillo

            </label>

            <select
                name="platillo_id"
                class="border rounded w-full p-3">

                @foreach($platillos as $platillo)

                    <option value="{{ $platillo->id }}">

                        {{ $platillo->nombre }}

                        - S/. {{ number_format($platillo->precio,2) }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="mb-5">

            <label>Cantidad</label>

            <input
                type="number"
                name="cantidad"
                min="1"
                value="1"
                class="border rounded w-full p-3">

        </div>

        <button
            class="bg-red-700 text-white px-6 py-3 rounded hover:bg-red-800">

            Continuar

        </button>

    </form>

</div>

@endsection