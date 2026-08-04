@extends('layouts.admin')

@section('title', 'Administración de Platillos')

@section('content')

<div class="container mx-auto py-8">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold">
            Administración de Platillos
        </h1>

        <a href="{{ route('admin.platillos.create') }}"
           class="bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700">

            Nuevo Platillo

        </a>

    </div>

    @if(session('success'))

        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-5">

            {{ session('success') }}

        </div>

    @endif

    <table class="w-full bg-white shadow rounded">

        <thead class="bg-red-700 text-white">
            <tr>

                <th class="p-3">ID</th>

                <th>Imagen</th>

                <th>Nombre</th>

                <th>Categoría</th>

                <th>Precio</th>

                <th>Estado</th>

                <th>Acciones</th>

            </tr>
        </thead>

        <tbody>

        @forelse($platillos as $platillo)

            <tr class="border-b">

                <td class="p-3">{{ $platillo->id }}</td>

                <td>

                    @if($platillo->imagen)

                        <img
                            src="{{ asset('storage/'.$platillo->imagen) }}"
                            width="90"
                            class="rounded">

                    @else

                        Sin imagen

                    @endif

                </td>

                <td>{{ $platillo->nombre }}</td>

                <td>{{ $platillo->categoria->nombre }}</td>

                <td>S/. {{ number_format($platillo->precio,2) }}</td>

                <td>{{ ucfirst($platillo->estado) }}</td>

                <td class="space-x-2">
                    <a href="{{ route('admin.platillos.edit', $platillo) }}"
                        class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                            Editar

                    </a>

                    <form action="{{ route('admin.platillos.destroy', $platillo) }}"
                            method="POST"
                            class="inline">

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            onclick="return confirm('¿Eliminar este platillo?')"
                            class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">

                            Eliminar

                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="6" class="text-center p-5">

                    No existen platillos registrados.

                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

    <div class="mt-5">

        {{ $platillos->links() }}

    </div>

</div>

@endsection