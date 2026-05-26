@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">

    <h1 class="text-3xl font-bold text-gray-800">
        Categorías
    </h1>

    <a href="{{ route('categorias.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl">

        Nueva Categoría

    </a>

</div>

<div class="bg-white rounded-2xl shadow overflow-hidden">

    <table class="w-full">

        <thead class="bg-gray-100">

            <tr>

                <th class="p-4">Imagen</th>
                <th class="p-4 text-left">Nombre</th>
                <th class="p-4 text-left">Slug</th>
                <th class="p-4 text-left">Estado</th>
                <th class="p-4 text-center">Acciones</th>

            </tr>

        </thead>

        <tbody>

            @foreach($categorias as $categoria)

            <tr class="border-t">

                <td class="p-4">

                    @if($categoria->imagen)

                        <img
                            src="{{ asset('storage/' . $categoria->imagen) }}"
                            class="w-14 h-14 rounded-xl object-cover">

                    @endif

                </td>

                <td class="p-4 font-semibold">

                    {{ $categoria->nombre }}

                </td>

                <td class="p-4 text-gray-500">

                    {{ $categoria->slug }}

                </td>

                <td class="p-4">

                    @if($categoria->estado)

                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

                            Activo

                        </span>

                    @else

                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">

                            Inactivo

                        </span>

                    @endif

                </td>

                <td class="p-4">

                    <div class="flex gap-2 justify-center">

                        <a href="{{ route('categorias.edit', $categoria) }}"
                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">

                            Editar

                        </a>

                        <form action="{{ route('categorias.destroy', $categoria) }}"
                              method="POST">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('¿Eliminar categoría?')"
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

@endsection