@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">

    <h1 class="text-3xl font-bold text-gray-800">
        Unidades de Medida
    </h1>

    <a href="{{ route('unidades-medida.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl">

        Nueva Unidad

    </a>

</div>

<div class="bg-white rounded-2xl shadow overflow-hidden">

    <table class="w-full">

        <thead class="bg-gray-100">

            <tr>

                <th class="p-4 text-left">Nombre</th>
                <th class="p-4 text-left">Abreviatura</th>
                <th class="p-4 text-left">Estado</th>
                <th class="p-4 text-center">Acciones</th>

            </tr>

        </thead>

        <tbody>

            @foreach($unidades as $unidad)

            <tr class="border-t">

                <td class="p-4 font-semibold">

                    {{ $unidad->nombre }}

                </td>

                <td class="p-4">

                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">

                        {{ $unidad->abreviatura }}

                    </span>

                </td>

                <td class="p-4">

                    @if($unidad->estado)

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

                        <a href="{{ route('unidades-medida.edit', $unidad) }}"
                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">

                            Editar

                        </a>

                        <form action="{{ route('unidades-medida.destroy', $unidad) }}"
                              method="POST">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('¿Eliminar unidad?')"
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