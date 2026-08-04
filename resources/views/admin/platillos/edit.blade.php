@extends('layouts.admin')

@section('title','Editar Platillo')

@section('content')

<div class="container mx-auto py-8 max-w-3xl">

    <h1 class="text-3xl font-bold mb-8">
        Editar Platillo
    </h1>

    <form
        action="{{ route('admin.platillos.update',$platillo) }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('admin.platillos.form')

        <button
            class="bg-blue-600 text-white px-6 py-3 rounded">

            Actualizar

        </button>

    </form>

</div>

@endsection