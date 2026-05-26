@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">

    <h1 class="text-3xl font-bold text-gray-800">
        Roles
    </h1>

    <a href="{{ route('roles.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl">

        Nuevo Rol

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
                <th class="p-4 text-center">Acciones</th>

            </tr>

        </thead>

        <tbody>

            @forelse($roles as $role)

            <tr class="border-t">

                <td class="p-4">
                    {{ $role->id }}
                </td>

                <td class="p-4">
                    {{ $role->name }}
                </td>

                <td class="p-4">

                    <div class="flex gap-2 justify-center">

                        <a href="{{ route('roles.permisos', $role) }}"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">

                            Permisos

                        </a>

                        <a href="{{ route('roles.edit', $role) }}"
                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">

                            Editar

                        </a>

                        <form action="{{ route('roles.destroy', $role) }}"
                              method="POST">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('¿Eliminar rol?')"
                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">

                                Eliminar

                            </button>

                        </form>

                    </div>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="3"
                    class="p-6 text-center text-gray-500">

                    No hay roles registrados

                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

</div>

<div class="mt-5">

    {{ $roles->links() }}

</div>

@endsection