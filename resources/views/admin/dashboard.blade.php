<x-app-layout>
    <div class="container py-5">
        <h1 class="display-5 fw-bold">
            Panel de Administración
        </h1>
        <hr>
        <p>
            Bienvenido {{ auth()->user()->name }}
        </p>
    </div>
</x-app-layout>