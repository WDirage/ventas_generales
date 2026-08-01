@extends('layouts.public')

@section('title', 'The Restaurant')

@section('content')

<!-- HERO -->

<section class="bg-gradient-to-r from-red-700 to-orange-500 text-white">

    <div class="max-w-7xl mx-auto px-6 py-24">

        <div class="grid md:grid-cols-2 gap-10 items-center">

            <div>

                <h1 class="text-6xl font-extrabold leading-tight">

                    El sabor perfecto para cada momento del día

                </h1>

                <p class="mt-8 text-xl">

                    Desayunos, almuerzos y cenas preparados con ingredientes frescos y de la mejor calidad.

                </p>

                <div class="mt-10 flex gap-5">

                    <a href="#menu"
                        class="bg-yellow-400 text-black px-6 py-3 rounded-lg font-bold hover:bg-yellow-300">

                        Ver menú

                    </a>

                    <a href="#contacto"
                        class="border border-white px-6 py-3 rounded-lg hover:bg-white hover:text-red-700">

                        Contáctanos

                    </a>

                </div>

            </div>

            <div>

                <img
                    src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4"
                    class="rounded-xl shadow-2xl"
                    alt="Restaurant">

            </div>

        </div>

    </div>

</section>

<!-- MENU -->

<section id="menu" class="py-20 bg-stone-100">

    <div class="max-w-7xl mx-auto">

        <h2 class="text-4xl font-bold text-center mb-12">

            Menú del Día

        </h2>

        <div class="grid md:grid-cols-3 gap-8">

            <div class="bg-yellow-100 rounded-xl p-8 shadow">

                <h3 class="text-3xl font-bold mb-4">

                    🍳 Desayuno

                </h3>

                <p>

                    Comienza tu día con energía.

                </p>

            </div>

            <div class="bg-orange-100 rounded-xl p-8 shadow">

                <h3 class="text-3xl font-bold mb-4">

                    🥩 Almuerzo

                </h3>

                <p>

                    Platos preparados al momento.

                </p>

            </div>

            <div class="bg-gray-800 text-white rounded-xl p-8 shadow">

                <h3 class="text-3xl font-bold mb-4">

                    🌙 Cena

                </h3>

                <p>

                    Una experiencia gastronómica única.

                </p>

            </div>

        </div>

    </div>

</section>

<!-- DESTACADOS -->

<section class="py-20">

    <div class="max-w-7xl mx-auto">

        <h2 class="text-4xl font-bold text-center mb-10">

            Platillos Destacados

        </h2>

        <div class="grid md:grid-cols-3 gap-8">

            <div class="bg-white rounded-xl shadow-lg p-6">

                <h3 class="text-2xl font-bold">

                    Lomo Saltado

                </h3>

                <p class="mt-3">

                    S/ 28.00

                </p>

            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">

                <h3 class="text-2xl font-bold">

                    Ceviche

                </h3>

                <p class="mt-3">

                    S/ 32.00

                </p>

            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">

                <h3 class="text-2xl font-bold">

                    Ají de Gallina

                </h3>

                <p class="mt-3">

                    S/ 25.00

                </p>

            </div>

        </div>

    </div>

</section>

@endsection