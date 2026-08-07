@extends('layouts.auth')
@section('title','Registro')
@section('content')

<h2 class="text-4xl font-bold mb-2">
    Crear Cuenta
</h2>

<p class="text-gray-500 mb-8">
    Completa los siguientes datos para registrarte.
</p>

<form method="POST" action="{{ route('register') }}">

    @csrf

    <!-- Nombre -->

    <div class="mb-4">
        <label class="block font-semibold mb-2">
            Nombre completo
        </label>

        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
            required
            autofocus
            class="w-full border rounded-lg px-4 py-3">

        @error('name')

            <p class="text-red-600 text-sm mt-2">
                {{ $message }}
            </p>
        @enderror
    </div>

    <!-- Correo -->

    <div class="mb-4">
        <label class="block font-semibold mb-2">
            Correo electrónico
        </label>

        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            required
            class="w-full border rounded-lg px-4 py-3">

        @error('email')

            <p class="text-red-600 text-sm mt-2">
                {{ $message }}
            </p>
        @enderror
    </div>

    <!-- DNI -->

    <div class="mb-4">
        <label class="block font-semibold mb-2">
            DNI
        </label>

        <input
            type="text"
            name="dni"
            maxlength="8"
            value="{{ old('dni') }}"
            required
            class="w-full border rounded-lg px-4 py-3">

        @error('dni')
            <p class="text-red-600 text-sm mt-2">
                {{ $message }}
            </p>
        @enderror
    </div>

    <!-- Teléfono -->

    <div class="mb-4">
        <label class="block font-semibold mb-2">
            Teléfono
        </label>

        <input
            type="text"
            name="phone"
            maxlength="9"
            value="{{ old('phone') }}"
            required
            class="w-full border rounded-lg px-4 py-3">

        @error('phone')

            <p class="text-red-600 text-sm mt-2">
                {{ $message }}
            </p>
        @enderror
    </div>

    <!-- Dirección -->

    <div class="mb-4">
        <label class="block font-semibold mb-2">
            Dirección
        </label>

        <input
            type="text"
            name="address"
            value="{{ old('address') }}"
            required
            class="w-full border rounded-lg px-4 py-3">

        @error('address')

            <p class="text-red-600 text-sm mt-2">
                {{ $message }}
            </p>
        @enderror
    </div>

    <!-- Contraseña -->

    <div class="mb-4">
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

    <!-- Confirmar contraseña -->

    <div class="mb-6">
        <label class="block font-semibold mb-2">
            Confirmar contraseña
        </label>

        <input
            type="password"
            name="password_confirmation"
            required
            class="w-full border rounded-lg px-4 py-3">
    </div>

    <button
        type="submit"
        class="w-full bg-red-700 hover:bg-red-800 text-white py-3 rounded-lg font-semibold transition">

        Crear Cuenta
    </button>
</form>

<div class="text-center mt-8">
    ¿Ya tienes una cuenta?
    <a
        href="{{ route('login') }}"
        class="text-red-700 font-semibold hover:underline">
        Inicia sesión
    </a>
</div>

@endsection