@extends('layouts.auth')
@section('title','Confirmar Contraseña')
@section('content')

<h2 class="text-4xl font-bold mb-2">
    Confirmar Contraseña
</h2>

<p class="text-gray-500 mb-8">
    Por motivos de seguridad, confirma tu contraseña antes de continuar.
</p>

<form
    method="POST"
    action="{{ route('password.confirm') }}">
    @csrf
    <div class="mb-6">
        <label class="block font-semibold mb-2">
            Contraseña
        </label>

        <input
            type="password"
            name="password"
            required
            autocomplete="current-password"
            class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-red-600 focus:outline-none">

        @error('password')

            <p class="text-red-600 text-sm mt-2">
                {{ $message }}
            </p>
        @enderror
    </div>

    <button
        type="submit"
        class="w-full bg-red-700 hover:bg-red-800 text-white py-3 rounded-lg font-semibold transition">
        Confirmar
    </button>
</form>

<div class="text-center mt-8">
    <a
        href="{{ route('home') }}"
        class="text-red-700 font-semibold hover:underline">
        ← Volver al inicio
    </a>
</div>

@endsection