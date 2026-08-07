@extends('layouts.auth')
@section('title','Iniciar Sesión')
@section('content')

<h2 class="text-4xl font-bold mb-2">
    Iniciar Sesión
</h2>

<p class="text-gray-500 mb-8">
    Ingresa tus credenciales para continuar.
</p>

@if(session('status'))

<div class="bg-green-100 border border-green-300 text-green-700 rounded-lg p-4 mb-6">
    {{ session('status') }}
</div>

@endif

<form
    method="POST"
    action="{{ route('login') }}">

    @csrf

    <div class="mb-5">
        <label class="block font-semibold mb-2">
            Correo electrónico
        </label>

        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            required
            autofocus
            class="w-full border rounded-lg px-4 py-3">

        @error('email')

            <p class="text-red-600 text-sm mt-2">
                {{ $message }}
            </p>
        @enderror
    </div>
    <div class="mb-5">

        <label class="block font-semibold mb-2">
            Contraseña
        </label>

        <input
            type="password"
            name="password"
            required
            class="w-full border rounded-lg px-4 py-3">
        @error('password')

            <p class="text-red-600 text-sm mt-2">
                {{ $message }}
            </p>
        @enderror
    </div>

    <div class="flex justify-between items-center mb-8">
        <label class="flex items-center gap-2">
            <input
                type="checkbox"
                name="remember">
            Recordarme
        </label>

        @if(Route::has('password.request'))
            <a
                href="{{ route('password.request') }}"
                class="text-red-700 hover:underline">
                ¿Olvidaste tu contraseña?
            </a>
        @endif
    </div>
    <button
        class="w-full bg-red-700 hover:bg-red-800 text-white py-3 rounded-lg font-semibold transition">
        Iniciar Sesión
    </button>
</form>

<div class="text-center mt-8">
    ¿No tienes cuenta?
    <a
        href="{{ route('register') }}"
        class="text-red-700 font-semibold hover:underline">
        Regístrate aquí
    </a>
</div>
@endsection