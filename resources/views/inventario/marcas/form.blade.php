<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <div>

        <label class="block mb-2 font-semibold">
            Nombre
        </label>

        <input type="text"
               name="nombre"
               value="{{ old('nombre', $marca->nombre ?? '') }}"
               class="w-full border rounded-xl px-4 py-3">

    </div>

    <div>

        <label class="block mb-2 font-semibold">
            Logo
        </label>

        <input type="file"
               name="logo"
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
        class="w-full border rounded-xl px-4 py-3">{{ old('descripcion', $marca->descripcion ?? '') }}</textarea>

</div>

<div class="mt-6">

    <label class="inline-flex items-center">

        <input type="checkbox"
               name="estado"
               value="1"

               @checked(old('estado', $marca->estado ?? 1))

               class="mr-2">

        Marca Activa

    </label>

</div>

<div class="mt-8">

    <button
        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">

        Guardar

    </button>

</div>