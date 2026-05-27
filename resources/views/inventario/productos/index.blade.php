@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">

    <h1 class="text-3xl font-bold text-gray-800">

        Productos

    </h1>

    <a
        href="{{ route('productos.create') }}"
        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl">

        Nuevo Producto

    </a>


</div>


<div class="mb-4">

    <input
        type="text"
        id="buscador"
        placeholder="Buscar producto..."
        class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

</div>

<div class="bg-white rounded-2xl shadow overflow-hidden">

    <table class="w-full">

        <thead class="bg-gray-100">

            <tr>

                <th class="p-4">Imagen</th>
                <th class="p-4 text-left">Producto</th>
         
                <th class="p-4 text-left">Código</th>
                       <th class="p-4 text-left">QR</th>
                <th class="p-4 text-left">Stock</th>
                <th class="p-4 text-left">Precio</th>
                <th class="p-4 text-left">Estado</th>
                <th class="p-4 text-center">Acciones</th>

            </tr>

        </thead>

        <tbody>

            @foreach($productos as $producto)

            <tr class="border-t hover:bg-gray-50 fila-producto">

                {{-- IMAGEN --}}

                <td class="p-4">

                    @if($producto->imagen)

                        <img
                            src="{{ asset('storage/' . $producto->imagen) }}"
                            class="w-16 h-16 rounded-xl object-cover">

                    @endif

                </td>

                {{-- PRODUCTO --}}

                <td class="p-4">

                    <div class="font-bold">

                        {{ $producto->nombre }}

                    </div>

                    <div class="text-sm text-gray-500">

                        {{ $producto->categoria->nombre }}

                    </div>

                </td>

                            {{-- QR --}}

                <td class="p-4 text-center">

                   <img
                        src="{{ asset('storage/' . $producto->codigo_barras) }}"
                        width="250"
                    >
                </td>

                {{-- BARCODE --}}

                <td class="p-4 text-center">

                   <img
                    src="{{ asset('storage/' . $producto->codigo_qr) }}"
                    width="150"
                >

                </td>

                {{-- STOCK --}}

                <td class="p-4">

                    @if(
                        $producto->stock_actual
                        <=
                        $producto->stock_minimo
                    )

                        <span
                            class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">

                            {{ $producto->stock_actual }}

                        </span>

                    @else

                        <span
                            class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

                            {{ $producto->stock_actual }}

                        </span>

                    @endif

                </td>

                {{-- PRECIO --}}

                <td class="p-4 font-bold">

                    S/
                    {{ number_format($producto->precio_venta, 2) }}

                </td>

                {{-- ESTADO --}}

                <td class="p-4">

                    @if($producto->estado)

                        <span
                            class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

                            Activo

                        </span>

                    @else

                        <span
                            class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">

                            Inactivo

                        </span>

                    @endif

                </td>

                {{-- ACCIONES --}}

                <td class="p-4">

                    <div class="flex gap-2 justify-center">

                        <a
                            href="{{ route('productos.edit', $producto) }}"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">

                            Editar

                        </a>

                        <form
                            action="{{ route('productos.destroy', $producto) }}"
                            method="POST">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('¿Eliminar producto?')"
                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">

                                Eliminar

                            </button>

                        </form>

                    </div>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>


<script>

document
    .getElementById('buscador')
    .addEventListener('keyup', function() {

        let texto = this.value.toLowerCase();

        let filas = document.querySelectorAll(
            '.fila-producto'
        );

        filas.forEach(function(fila) {

            let contenido =
                fila.innerText.toLowerCase();

            if (contenido.includes(texto)) {

                fila.style.display = '';

            } else {

                fila.style.display = 'none';
            }
        });
    });

</script>

@endsection