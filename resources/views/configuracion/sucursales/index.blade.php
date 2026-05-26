@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">

    <h1 class="text-3xl font-bold text-gray-800">
        Sucursales
    </h1>

    <a href="{{ route('sucursales.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl">

        Nueva Sucursal

    </a>

</div>

@if(session('success'))

<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-5">

    {{ session('success') }}

</div>

@endif

<div class="bg-white rounded-2xl shadow overflow-hidden">

    <table class="w-full">

        <thead class="bg-gray-100">

            <tr>

                <th class="p-4 text-left">ID</th>
                <th class="p-4 text-left">Nombre</th>
                <th class="p-4 text-left">Código</th>
                <th class="p-4 text-left">Teléfono</th>
                <th class="p-4 text-left">Estado</th>
                <th class="p-4 text-center">Acciones</th>

            </tr>

        </thead>

        <tbody>

            @forelse($sucursales as $sucursal)

            <tr class="border-t">

                <td class="p-4">
                    {{ $sucursal->id }}
                </td>

                <td class="p-4">
                    {{ $sucursal->nombre }}
                </td>

                <td class="p-4">
                    {{ $sucursal->codigo }}
                </td>

                <td class="p-4">
                    {{ $sucursal->telefono }}
                </td>

                <td class="p-4">

                    @if($sucursal->estado)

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

                        <a href="{{ route('sucursales.edit', $sucursal) }}"
                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">

                            Editar

                        </a>

                        <form action="{{ route('sucursales.destroy', $sucursal) }}"
                              method="POST">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('¿Eliminar sucursal?')"
                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">

                                Eliminar

                            </button>

                        </form>

                    </div>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="6"
                    class="p-6 text-center text-gray-500">

                    No hay sucursales registradas

                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

</div>

<div class="mt-5">

    {{ $sucursales->links() }}

</div>

@endsection