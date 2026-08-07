@extends('layouts.auth')
@section('title','Restablecer Contraseña')
@section('content')

<h2 class="text-4xl font-bold mb-2">
    Restablecer Contraseña
</h2>

<p class="text-gray-500 mb-8">
    Ingresa una nueva contraseña para tu cuenta.
</p>

<form method="POST" action="{{ route('password.store') }}">
    @csrf
    <input
        type="hidden"
        name="token"
        value="{{ $request->route('token') }}">

    <!-- Correo -->

    <div class="mb-4">
        <label class="block font-semibold mb-2">
            Correo electrónico
        </label>

        <input
            type="email"
            name="email"
            value="{{ old('email', $request->email) }}"
            required
            autofocus
            class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-red-600 focus:outline-none">

        @error('email')

            <p class="text-red-600 text-sm mt-2">
                {{ $message }}
            </p>
        @enderror
    </div>

    <!-- Contraseña -->

    <div class="mb-4">
        <label class="block font-semibold mb-2">
            Nueva contraseña
        </label>

        <input
            type="password"
            name="password"
            required
            class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-red-600 focus:outline-none">

        @error('password')
            <p class="text-red-600 text-sm mt-2">
                {{ $message }}
            </p>
        @enderror
    </div>

    <!-- Confirmar contraseña -->

    <div class="mb-6">
        <label class="block font-semibold mb-2">
            Confirmar contraseña
        </label>

        <input
            type="password"
            name="password_confirmation"
            required
            class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-red-600 focus:outline-none">

        @error('password_confirmation')
            <p class="text-red-600 text-sm mt-2">
                {{ $message }}
            </p>
        @enderror
    </div>

    <button
        type="submit"
        class="w-full bg-red-700 hover:bg-red-800 text-white py-3 rounded-lg font-semibold transition">
        Restablecer Contraseña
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