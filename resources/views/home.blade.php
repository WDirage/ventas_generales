@extends('layouts.app')

@section('title', 'The Restaurant')

@section('content')

<!-- Sección Hero (Debajo del nav) -->
<section class="bg-gradient-to-r from-red-700 to-orange-500 text-white">
    <div class="container mx-auto py-24 text-center">
        <h1 class="text-6xl font-extrabold mb-6">
            Bienvenido a The Restaurant
        </h1>
        <p class="text-2xl mb-8">
            La mejor comida preparada al instante.
        </p>
        <a href="#platillos"
           class="bg-white text-red-700 px-8 py-4 rounded-lg text-xl font-bold hover:bg-gray-100 transition">
            Ver Menú
        </a>
    </div>
</section>

<!-- Sección Categorías (Debajo del Hero) -->
<section class="container mx-auto py-10">
    <h2 class="text-3xl font-bold mb-6">
        Categorías
    </h2>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('home') }}"
           class="bg-gray-300 px-5 py-2 rounded-full">
            Todas
        </a>
        @foreach($categorias as $categoria)
            <a href="{{ route('home',['categoria'=>$categoria->id]) }}"
               class="bg-red-600 text-white px-5 py-2 rounded-full hover:bg-red-700 transition">
                {{ $categoria->nombre }}
            </a>
        @endforeach
    </div>
</section>

<!-- Listado de Platillos (Enlazado con el id #platillos) -->
<div id="platillos" class="container mx-auto py-10">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($platillos as $platillo)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            @if($platillo->imagen)
                <img src="{{ asset('storage/'.$platillo->imagen) }}" class="w-full h-56 object-cover">
            @else
                <div class="h-56 flex items-center justify-center bg-gray-200">
                    Sin imagen
                </div>
            @endif

            <div class="p-5">
                <h2 class="text-2xl font-bold">
                    {{ $platillo->nombre }}
                </h2>
                <p class="text-gray-600 mt-2">
                    {{ $platillo->descripcion }}
                </p>
                <p class="mt-3">
                    <strong>Categoría:</strong>
                    {{ $platillo->categoria->nombre }}
                </p>
                <p>
                    <strong>Stock:</strong>
                    {{ $platillo->stock }}
                </p>
                <p class="text-2xl font-bold text-red-700 mt-4">
                    S/. {{ number_format($platillo->precio,2) }}
                </p>

                @auth
                <form action="{{ route('carrito.agregar') }}" method="POST" class="mt-5">
                    @csrf
                    <input type="hidden" name="platillo_id" value="{{ $platillo->id }}">
                    <input type="number" name="cantidad" min="1" max="{{ $platillo->stock }}" value="1" class="border rounded w-full p-2 mb-3">
                    <button class="w-full bg-red-700 hover:bg-red-800 text-white py-3 rounded transition">
                        Agregar al carrito
                    </button>
                </form>
                @else
                    <a href="{{ route('login') }}" class="block text-center bg-blue-600 hover:bg-blue-700 text-white py-3 rounded mt-5 transition">
                        Inicia sesión para comprar
                    </a>
                @endauth
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $platillos->links() }}
    </div>
</div>

@endsection