<div>

    <label class="block mb-2 font-semibold">
        Nombre Rol
    </label>

    <input type="text"
           name="name"
           value="{{ old('name', $role->name ?? '') }}"
           class="w-full border rounded-xl px-4 py-3">

    @error('name')

        <p class="text-red-500 text-sm mt-1">
            {{ $message }}
        </p>

    @enderror

</div>

<div class="mt-6">

    <button
        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">

        Guardar

    </button>

</div>