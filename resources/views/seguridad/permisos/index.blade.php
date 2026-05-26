@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">

    <h1 class="text-3xl font-bold text-gray-800">
        Permisos
    </h1>

    <a href="{{ route('permisos.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl">

        Nuevo Permiso

    </a>

</div>

<div class="bg-white rounded-2xl shadow overflow-hidden">

    <table class="w-full">

        <thead class="bg-gray-100">

            <tr>

                <th class="p-4 text-left">ID</th>
                <th class="p-4 text-left">Permiso</th>
                <th class="p-4 text-center">Acciones</th>

            </tr>

        </thead>

        <tbody>

            @foreach($permisos as $permiso)

            <tr class="border-t">

                <td class="p-4">
                    {{ $permiso->id }}
                </td>

                <td class="p-4">
                    {{ $permiso->name }}
                </td>

                <td class="p-4">

                    <div class="flex gap-2 justify-center">

                        <a href="{{ route('permisos.edit', $permiso) }}"
                           class="bg-yellow-500 text-white px-4 py-2 rounded-lg">

                            Editar

                        </a>

                        <form action="{{ route('permisos.destroy', $permiso) }}"
                              method="POST">

                            @csrf
                            @method('DELETE')

                            <button
                                class="bg-red-500 text-white px-4 py-2 rounded-lg">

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