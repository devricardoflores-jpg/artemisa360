@if ($errors->any())

    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">

        <ul>

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    {{-- CATEGORIA --}}
    <div>

        <label class="block mb-2 font-semibold">
            Categoría
        </label>

        <select
            name="categoria_id"
            class="w-full border rounded-xl px-4 py-3">

            <option value="">
                Seleccionar
            </option>

            @foreach($categorias as $categoria)

                <option
                    value="{{ $categoria->id }}"

                    @selected(
                        old(
                            'categoria_id',
                            $producto->categoria_id ?? ''
                        ) == $categoria->id
                    )>

                    {{ $categoria->nombre }}

                </option>

            @endforeach

        </select>

    </div>

    {{-- MARCA --}}
    <div>

        <label class="block mb-2 font-semibold">
            Marca
        </label>

        <select
            name="marca_id"
            class="w-full border rounded-xl px-4 py-3">

            <option value="">
                Seleccionar
            </option>

            @foreach($marcas as $marca)

                <option
                    value="{{ $marca->id }}"

                    @selected(
                        old(
                            'marca_id',
                            $producto->marca_id ?? ''
                        ) == $marca->id
                    )>

                    {{ $marca->nombre }}

                </option>

            @endforeach

        </select>

    </div>

    {{-- UNIDAD --}}
    <div>

        <label class="block mb-2 font-semibold">
            Unidad Medida
        </label>

        <select
            name="unidad_medida_id"
            class="w-full border rounded-xl px-4 py-3">

            <option value="">
                Seleccionar
            </option>

            @foreach($unidades as $unidad)

                <option
                    value="{{ $unidad->id }}"

                    @selected(
                        old(
                            'unidad_medida_id',
                            $producto->unidad_medida_id ?? ''
                        ) == $unidad->id
                    )>

                    {{ $unidad->nombre }}

                </option>

            @endforeach

        </select>

    </div>

</div>

{{-- PRODUCTO --}}

<div class="mt-6">

    <label class="block mb-2 font-semibold">
        Nombre Producto
    </label>

    <input
        type="text"
        name="nombre"

        value="{{ old('nombre', $producto->nombre ?? '') }}"

        class="w-full border rounded-xl px-4 py-3">

</div>

{{-- DESCRIPCION --}}

<div class="mt-6">

    <label class="block mb-2 font-semibold">
        Descripción
    </label>

    <textarea
        name="descripcion"
        rows="4"
        class="w-full border rounded-xl px-4 py-3">{{ old('descripcion', $producto->descripcion ?? '') }}</textarea>

</div>

{{-- PRECIOS --}}

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-6">

    <div>

        <label class="block mb-2 font-semibold">
            Precio Compra
        </label>

        <input
            type="number"
            step="0.01"
            name="precio_compra"

            value="{{ old('precio_compra', $producto->precio_compra ?? 0) }}"

            class="w-full border rounded-xl px-4 py-3">

    </div>

    <div>

        <label class="block mb-2 font-semibold">
            Precio Venta
        </label>

        <input
            type="number"
            step="0.01"
            name="precio_venta"

            value="{{ old('precio_venta', $producto->precio_venta ?? 0) }}"

            class="w-full border rounded-xl px-4 py-3">

    </div>

    <div>

        <label class="block mb-2 font-semibold">
            Stock Inicial
        </label>

        <input
            type="number"
            name="stock_actual"

            value="{{ old('stock_actual', $producto->stock_actual ?? 0) }}"

            class="w-full border rounded-xl px-4 py-3">

    </div>

    <div>

        <label class="block mb-2 font-semibold">
            Stock Mínimo
        </label>

        <input
            type="number"
            name="stock_minimo"

            value="{{ old('stock_minimo', $producto->stock_minimo ?? 0) }}"

            class="w-full border rounded-xl px-4 py-3">

    </div>

</div>

{{-- SUCURSALES --}}

<div class="mt-8">

    <label class="block mb-4 font-bold text-lg">

        Sucursales

    </label>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

        @foreach($sucursales as $sucursal)

            <label
                class="border rounded-xl p-4 flex items-center gap-3 hover:bg-gray-50">

                <input
                    type="checkbox"
                    name="sucursales[]"
                    value="{{ $sucursal->id }}"

                    @if(isset($producto))

                        {{ $producto->sucursales->contains($sucursal->id) ? 'checked' : '' }}

                    @endif

                    class="w-5 h-5">

                <span>

                    {{ $sucursal->nombre }}

                </span>

            </label>

        @endforeach

    </div>

</div>

{{-- IMAGEN PRINCIPAL --}}

<div class="mt-8">

    <label class="block mb-2 font-semibold">
        Imagen Principal
    </label>

    <input
        type="file"
        name="imagen"
        class="w-full border rounded-xl px-4 py-3">

</div>

{{-- MULTIPLES IMAGENES --}}

<div class="mt-6">

    <label class="block mb-2 font-semibold">
        Imágenes Adicionales
    </label>

    <input
        type="file"
        name="imagenes[]"
        multiple
        class="w-full border rounded-xl px-4 py-3">

</div>

{{-- IGV --}}

<div class="mt-6">

    <label class="inline-flex items-center">

        <input
            type="checkbox"
            name="tiene_igv"
            value="1"

            @checked(
                old(
                    'tiene_igv',
                    $producto->tiene_igv ?? 1
                )
            )

            class="mr-2">

        Aplicar IGV

    </label>

</div>

{{-- ESTADO --}}

<div class="mt-4">

    <label class="inline-flex items-center">

        <input
            type="checkbox"
            name="estado"
            value="1"

            @checked(
                old(
                    'estado',
                    $producto->estado ?? 1
                )
            )

            class="mr-2">

        Producto Activo

    </label>

</div>

{{-- BOTON --}}

<div class="mt-8">

    <button
        type="submit"
        class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-semibold">

        Guardar Producto

    </button>

</div>