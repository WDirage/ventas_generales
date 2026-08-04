@extends('layouts.admin')

@section('title','Usuarios')

@section('content')

<div class="flex justify-between items-center mb-8">

    <h1 class="text-3xl font-bold">

        Usuarios Registrados

    </h1>

</div>

<form method="GET"
      action="{{ route('admin.usuarios.index') }}"
      class="mb-6">

    <div class="flex gap-3">

        <input
            type="text"
            name="buscar"
            value="{{ $buscar }}"
            placeholder="Buscar usuario..."
            class="border rounded-lg px-4 py-2 w-80">

        <button
            class="bg-blue-600 text-white px-5 rounded hover:bg-blue-700">

            Buscar

        </button>

    </div>

</form>

<table class="w-full bg-white rounded-xl shadow">

<thead class="bg-red-700 text-white">

<tr>

    <th class="p-4 text-left">ID</th>

    <th class="text-left">Nombre</th>

    <th class="text-left">Correo</th>

    <th class="text-left">DNI</th>

    <th class="text-left">Rol</th>

    <th class="text-center">Acciones</th>

</tr>

</thead>

<tbody>

@foreach($usuarios as $usuario)

<tr class="border-b hover:bg-orange-50 transition">

<td class="p-4">{{ $usuario->id }}</td>

<td>{{ $usuario->name }}</td>

<td>{{ $usuario->email }}</td>

<td>{{ $usuario->dni }}</td>

<td>{{ ucfirst($usuario->role) }}</td>

<td class="p-3">

    <div class="flex gap-2">

        <a
            href="{{ route('admin.usuarios.edit', $usuario) }}"
            class="bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700">

            Editar

        </a>

        @if($usuario->id != auth()->id())

        <form
            action="{{ route('admin.usuarios.destroy', $usuario) }}"
            method="POST"
            onsubmit="return confirm('¿Deseas eliminar este usuario?')">

            @csrf
            @method('DELETE')

            <button
                type="submit"
                class="bg-red-600 text-white px-3 py-2 rounded hover:bg-red-700">

                Eliminar

            </button>

        </form>

        @endif

    </div>

</td>
</tr>

@endforeach

</tbody>

</table>

<div class="mt-5">

{{ $usuarios->links() }}

</div>

@endsection