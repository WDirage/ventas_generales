@extends('layouts.admin')

@section('title','Nuevo Platillo')

@section('content')

<div class="container mx-auto py-8 max-w-3xl">

    <h1 class="text-3xl font-bold mb-8">
        Registrar Platillo
    </h1>

    <form action="{{ route('admin.platillos.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @include('admin.platillos.form')

        <button
            class="bg-green-600 text-white px-6 py-3 rounded mt-6 hover:bg-green-700">

            Guardar Platillo

        </button>

    </form>

</div>

@endsection