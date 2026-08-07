@extends('layouts.auth')
@section('title','Verificar Correo')
@section('content')

<h2 class="text-4xl font-bold mb-2">
    Verifica tu correo
</h2>

<p class="text-gray-500 leading-relaxed mb-8">
    Gracias por registrarte en <strong>The Restaurant</strong>.
    <br><br>
    Antes de continuar, revisa tu correo electrónico y haz clic en el enlace de verificación que acabamos de enviarte.
    <br><br>
    Si no recibiste el mensaje, puedes solicitar uno nuevo.
</p>

@if(session('status') == 'verification-link-sent')

<div class="bg-green-100 border border-green-300 text-green-700 rounded-lg p-4 mb-6">
    Se ha enviado un nuevo enlace de verificación a tu correo electrónico.
</div>

@endif

<form
    method="POST"
    action="{{ route('verification.send') }}">

    @csrf

    <button
        class="w-full bg-red-700 hover:bg-red-800 text-white py-3 rounded-lg font-semibold transition">
        Reenviar correo de verificación
    </button>
</form>

<form
    method="POST"
    action="{{ route('logout') }}"
    class="mt-5">

    @csrf

    <button
        type="submit"
        class="w-full border border-red-700 text-red-700 hover:bg-red-700 hover:text-white py-3 rounded-lg transition">
        Cerrar sesión
    </button>
</form>

@endsection