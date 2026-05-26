<div>

    <label class="block mb-2 font-semibold">
        Nombre Permiso
    </label>

    <input type="text"
           name="name"
           value="{{ old('name', $permiso->name ?? '') }}"
           class="w-full border rounded-xl px-4 py-3">

</div>

<div class="mt-6">

    <button
        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">

        Guardar

    </button>

</div>