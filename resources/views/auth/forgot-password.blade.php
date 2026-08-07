@extends('layouts.auth')
@section('title','Recuperar Contraseña')
@section('content')

<h2 class="text-4xl font-bold mb-2">
    Recuperar Contraseña
</h2>

<p class="text-gray-500 mb-8 leading-relaxed">
    ¿Olvidaste tu contraseña?
    <br><br>
    Ingresa tu correo electrónico y te enviaremos un enlace para restablecerla.
</p>

@if(session('status'))
    <div class="bg-green-100 border border-green-300 text-green-700 rounded-lg p-4 mb-6">
        {{ session('status') }}
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="mb-6">
        <label class="block font-semibold mb-2">
            Correo electrónico
        </label>

        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            required
            autofocus
            class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-red-600 focus:outline-none">

        @error('email')
            <p class="text-red-600 text-sm mt-2">
                {{ $message }}
            </p>
        @enderror
    </div>

    <button
        type="submit"
        class="w-full bg-red-700 hover:bg-red-800 text-white py-3 rounded-lg font-semibold transition">
        Enviar enlace de recuperación
    </button>
</form>

<div class="text-center mt-8">
    <a
        href="{{ route('login') }}"
        class="text-red-700 font-semibold hover:underline">
        ← Volver al inicio de sesión
    </a>
</div>

@endsection