@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">

    <h1 class="text-3xl font-bold text-gray-800">
        Usuarios
    </h1>

    <a href="{{ route('usuarios.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl">

        Nuevo Usuario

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

                <th class="p-4">Foto</th>
                <th class="p-4 text-left">Nombre</th>
                <th class="p-4 text-left">Correo</th>
                <th class="p-4 text-left">Rol</th>
                <th class="p-4 text-left">Sucursal</th>
                <th class="p-4 text-left">Estado</th>
                <th class="p-4 text-center">Acciones</th>

            </tr>

        </thead>

        <tbody>

            @forelse($usuarios as $usuario)

            <tr class="border-t">

                <td class="p-4">

                    @if($usuario->foto)

                        <img
                            src="{{ asset('storage/' . $usuario->foto) }}"
                            class="w-12 h-12 rounded-full object-cover">

                    @else

                        <img
                            src="https://ui-avatars.com/api/?name={{ $usuario->name }}"
                            class="w-12 h-12 rounded-full">

                    @endif

                </td>

                <td class="p-4">
                    {{ $usuario->name }}
                </td>

                <td class="p-4">
                    {{ $usuario->email }}
                </td>

                <td class="p-4">

                    @foreach($usuario->roles as $rol)

                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">

                            {{ $rol->name }}

                        </span>

                    @endforeach

                </td>

                <td class="p-4">
                    {{ $usuario->sucursal->nombre ?? '-' }}
                </td>

                <td class="p-4">

                    @if($usuario->estado)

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

                        <a href="{{ route('usuarios.edit', $usuario) }}"
                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">

                            Editar

                        </a>

                        <form action="{{ route('usuarios.destroy', $usuario) }}"
                              method="POST">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('¿Eliminar usuario?')"
                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">

                                Eliminar

                            </button>

                        </form>

                    </div>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="7"
                    class="p-6 text-center text-gray-500">

                    No hay usuarios registrados

                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

</div>

<div class="mt-5">

    {{ $usuarios->links() }}

</div>

@endsection