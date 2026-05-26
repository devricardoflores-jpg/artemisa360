<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <div>

        <label class="block mb-2 font-semibold">
            Nombre
        </label>

        <input type="text"
               name="name"
               value="{{ old('name', $usuario->name ?? '') }}"
               class="w-full border rounded-xl px-4 py-3">

        @error('name')

            <p class="text-red-500 text-sm mt-1">
                {{ $message }}
            </p>

        @enderror

    </div>

    <div>

        <label class="block mb-2 font-semibold">
            Correo
        </label>

        <input type="email"
               name="email"
               value="{{ old('email', $usuario->email ?? '') }}"
               class="w-full border rounded-xl px-4 py-3">

    </div>

    <div>

        <label class="block mb-2 font-semibold">
            Teléfono
        </label>

        <input type="text"
               name="telefono"
               value="{{ old('telefono', $usuario->telefono ?? '') }}"
               class="w-full border rounded-xl px-4 py-3">

    </div>

    <div>

        <label class="block mb-2 font-semibold">
            Password
        </label>

        <input type="password"
               name="password"
               class="w-full border rounded-xl px-4 py-3">

    </div>

    <div>

        <label class="block mb-2 font-semibold">
            Rol
        </label>

        <select name="rol"
                class="w-full border rounded-xl px-4 py-3">

            <option value="">
                Seleccionar
            </option>

            @foreach($roles as $rol)

                <option
                    value="{{ $rol->name }}"

                    @if(isset($usuario) && $usuario->hasRole($rol->name))
                        selected
                    @endif>

                    {{ $rol->name }}

                </option>

            @endforeach

        </select>

    </div>

    <div>

        <label class="block mb-2 font-semibold">
            Sucursal
        </label>

        <select name="sucursal_id"
                class="w-full border rounded-xl px-4 py-3">

            <option value="">
                Seleccionar
            </option>

            @foreach($sucursales as $sucursal)

                <option
                    value="{{ $sucursal->id }}"

                    @selected(old('sucursal_id', $usuario->sucursal_id ?? '') == $sucursal->id)>

                    {{ $sucursal->nombre }}

                </option>

            @endforeach

        </select>

    </div>

</div>

<div class="mt-6">

    <label class="block mb-2 font-semibold">
        Foto Perfil
    </label>

    <input type="file"
           name="foto"
           class="w-full border rounded-xl px-4 py-3">

</div>

<div class="mt-6">

    <label class="inline-flex items-center">

        <input type="checkbox"
               name="estado"
               value="1"

               @checked(old('estado', $usuario->estado ?? 1))

               class="mr-2">

        Usuario Activo

    </label>

</div>

<div class="mt-6">

    <button
        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">

        Guardar

    </button>

</div>