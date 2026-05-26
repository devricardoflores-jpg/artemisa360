@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold text-gray-800 mb-6">

    Permisos del Rol:
    {{ $role->name }}

</h1>

<div class="bg-white rounded-2xl shadow p-6">

    <form action="{{ route('roles.permisos.guardar', $role) }}"
          method="POST">

        @csrf

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            @foreach($permisos as $permiso)

                <label
                    class="flex items-center gap-3 border rounded-xl p-4 hover:bg-gray-50">

                    <input
                        type="checkbox"
                        name="permisos[]"
                        value="{{ $permiso->name }}"

                        @checked(
                            $role->hasPermissionTo($permiso->name)
                        )

                        class="w-5 h-5">

                    <span class="font-medium">

                        {{ $permiso->name }}

                    </span>

                </label>

            @endforeach

        </div>

        <div class="mt-8">

            <button
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">

                Guardar Permisos

            </button>

        </div>

    </form>

</div>

@endsection