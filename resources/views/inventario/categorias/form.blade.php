<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <div>

        <label class="block mb-2 font-semibold">
            Nombre
        </label>

        <input type="text"
               name="nombre"
               value="{{ old('nombre', $categoria->nombre ?? '') }}"
               class="w-full border rounded-xl px-4 py-3">

    </div>

    <div>

        <label class="block mb-2 font-semibold">
            Ícono
        </label>

        <input type="text"
               name="icono"
               placeholder="fa-solid fa-box"
               value="{{ old('icono', $categoria->icono ?? '') }}"
               class="w-full border rounded-xl px-4 py-3">

    </div>

</div>

<div class="mt-6">

    <label class="block mb-2 font-semibold">
        Descripción
    </label>

    <textarea
        name="descripcion"
        rows="4"
        class="w-full border rounded-xl px-4 py-3">{{ old('descripcion', $categoria->descripcion ?? '') }}</textarea>

</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">

    <div>

        <label class="block mb-2 font-semibold">
            Color
        </label>

        <input type="color"
               name="color"
               value="{{ old('color', $categoria->color ?? '#2563eb') }}"
               class="w-full h-14 border rounded-xl">

    </div>

    <div>

        <label class="block mb-2 font-semibold">
            Imagen
        </label>

        <input type="file"
               name="imagen"
               class="w-full border rounded-xl px-4 py-3">

    </div>

</div>

<div class="mt-6">

    <label class="inline-flex items-center">

        <input type="checkbox"
               name="estado"
               value="1"

               @checked(old('estado', $categoria->estado ?? 1))

               class="mr-2">

        Categoría Activa

    </label>

</div>

<div class="mt-8">

    <button
        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">

        Guardar

    </button>

</div>