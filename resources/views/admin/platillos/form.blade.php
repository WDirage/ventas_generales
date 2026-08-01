<div class="mb-4">

    <label>Categoría</label>

    <select
        name="categoria_id"
        class="w-full border rounded p-2">

        @foreach($categorias as $categoria)

            <option value="{{ $categoria->id }}">

                {{ $categoria->nombre }}

            </option>

        @endforeach

    </select>

</div>

<div class="mb-4">

    <label>Nombre</label>

    <input
        type="text"
        name="nombre"
        class="w-full border rounded p-2"
        value="{{ old('nombre') }}">

</div>

<div class="mb-4">

    <label>Descripción</label>

    <textarea
        name="descripcion"
        class="w-full border rounded p-2"
        rows="5">{{ old('descripcion') }}</textarea>

</div>

<div class="mb-4">

    <label>Precio</label>

    <input
        type="number"
        step="0.01"
        name="precio"
        class="w-full border rounded p-2">

</div>

<div class="mb-4">

    <label>Stock</label>

    <input
        type="number"
        name="stock"
        class="w-full border rounded p-2"
        value="0">

</div>

<div class="mb-4">

    <label>Imagen</label>

    <input
        type="file"
        name="imagen">

</div>

<div class="mb-4">

    <label>

        <input
            type="checkbox"
            name="destacado"
            value="1">

        Platillo destacado

    </label>

</div>