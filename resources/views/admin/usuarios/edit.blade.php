@extends('layouts.admin')

@section('title','Editar Usuario')

@section('content')

<h1 class="text-3xl font-bold mb-8">

Editar Usuario

</h1>

<form
action="{{ route('admin.usuarios.update',$usuario) }}"
method="POST"
class="bg-white p-8 rounded-xl shadow">

@csrf
@method('PUT')

@include('admin.usuarios.form')

<button
class="mt-6 bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded">

Guardar Cambios

</button>

</form>

@endsection