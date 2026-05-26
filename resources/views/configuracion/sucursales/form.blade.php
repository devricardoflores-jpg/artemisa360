<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <div>

        <label class="block mb-2 font-semibold">
            Nombre
        </label>

        <input type="text"
               name="nombre"
               value="{{ old('nombre', $sucursale->nombre ?? '') }}"
               class="w-full border rounded-xl px-4 py-3">

        @error('nombre')
            <p class="text-red-500 text-sm mt-1">
                {{ $message }}
            </p>
        @enderror

    </div>

    <div>

        <label class="block mb-2 font-semibold">
            Código
        </label>

        <input type="text"
               name="codigo"
               value="{{ old('codigo', $sucursale->codigo ?? '') }}"
               class="w-full border rounded-xl px-4 py-3">

    </div>

    <div>

        <label class="block mb-2 font-semibold">
            Teléfono
        </label>

        <input type="text"
               name="telefono"
               value="{{ old('telefono', $sucursale->telefono ?? '') }}"
               class="w-full border rounded-xl px-4 py-3">

    </div>

    <div>

        <label class="block mb-2 font-semibold">
            Correo
        </label>

        <input type="email"
               name="correo"
               value="{{ old('correo', $sucursale->correo ?? '') }}"
               class="w-full border rounded-xl px-4 py-3">

    </div>

</div>

<div class="mt-6">

    <label class="block mb-2 font-semibold">
        Dirección
    </label>

    <textarea name="direccion"
              rows="3"
              class="w-full border rounded-xl px-4 py-3">{{ old('direccion', $sucursale->direccion ?? '') }}</textarea>

</div>

<div class="mt-6">

    <button
        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">

        Guardar

    </button>

</div>