<aside class="w-72 bg-gradient-to-b from-gray-900 to-gray-800 text-white min-h-screen shadow-2xl overflow-y-auto">
    
  <div class="mb-5 text-center">

    <h1 class="text-2xl font-extrabold tracking-wide">

        VENTAS360

    </h1>

    <p class="text-xs text-gray-500">

        ERP Multisucursal

    </p>

</div>


<div class="p-5 border-b border-gray-700">

    <div class="flex items-center gap-4">

        {{-- FOTO PERFIL --}}
        <div>

            @if(auth()->user()->foto)

                <img
                    src="{{ asset('storage/' . auth()->user()->foto) }}"
                    class="w-16 h-16 rounded-full object-cover border-4 border-gray-700 shadow">

            @else

                <img
                    src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=111827&color=ffffff&size=128"
                    class="w-16 h-16 rounded-full border-4 border-gray-700 shadow">

            @endif

        </div>

        {{-- DATOS USUARIO --}}
        <div class="flex-1">

            <h2 class="text-lg font-bold text-white leading-tight">

                {{ auth()->user()->name }}

            </h2>

            <p class="text-sm text-gray-400">

                @foreach(auth()->user()->roles as $rol)

                    {{ $rol->name }}

                @endforeach

            </p>

            <p class="text-xs text-gray-500 mt-1">

                {{ auth()->user()->sucursal->nombre ?? 'Sin sucursal' }}

            </p>

        </div>

    </div>

</div>



    <nav class="p-4 space-y-2">

        {{-- DASHBOARD --}}
        <a href="{{ route('dashboard') }}"
           class="block px-4 py-3 rounded-lg hover:bg-gray-700 transition duration-200">

            Dashboard

        </a>

        {{-- SEGURIDAD --}}
        <div>

            <p class="text-gray-400 text-xs uppercase mt-5 mb-2">
                Seguridad
            </p>

         <a href="{{ route('usuarios.index') }}"
            class="block px-4 py-2 rounded hover:bg-gray-700 transition duration-200">

                Usuarios

            </a>

          <a href="{{ route('roles.index') }}"
            class="block px-4 py-2 rounded hover:bg-gray-700 transition duration-200">

                Roles

            </a>

             <a href="{{ route('permisos.index') }}"
               class="block px-4 py-2 rounded hover:bg-gray-700 transition duration-200">

                Permisos

            </a>

        </div>

        {{-- CONFIGURACION --}}
        <div>

            <p class="text-gray-400 text-xs uppercase mt-5 mb-2">
                Configuración
            </p>

            <a href="{{ route('sucursales.index') }}"
               class="block px-4 py-2 rounded hover:bg-gray-700 transition duration-200">

                Sucursales

            </a>

        </div>

        {{-- INVENTARIO --}}
        <div>

            <p class="text-gray-400 text-xs uppercase mt-5 mb-2">
                Inventario
            </p>

           <a href="{{ route('categorias.index') }}"
            class="block px-4 py-2 rounded hover:bg-gray-700 transition duration-200">

                Categorías

            </a>

          <a href="{{ route('marcas.index') }}"
            class="block px-4 py-2 rounded hover:bg-gray-700 transition duration-200">

                Marcas

            </a>

            <a href="{{ route('unidades-medida.index') }}"
            class="block px-4 py-2 rounded hover:bg-gray-700 transition duration-200">

                Unidades Medida

            </a>

            @can('ver productos')

                    <a href="{{ route('productos.index') }}"
                    class="block px-4 py-2 rounded transition duration-200
                    {{ request()->routeIs('productos.*')
                            ? 'bg-blue-600 text-white'
                            : 'hover:bg-gray-700'
                    }}">

                        Productos

                    </a>

            @endcan

            <a href="#"
               class="block px-4 py-2 rounded hover:bg-gray-700 transition duration-200">

                Stock

            </a>

            <a href="#"
               class="block px-4 py-2 rounded hover:bg-gray-700 transition duration-200">

                Kardex

            </a>

        </div>

        {{-- COMPRAS --}}
        <div>

            <p class="text-gray-400 text-xs uppercase mt-5 mb-2">
                Compras
            </p>

            <a href="#"
               class="block px-4 py-2 rounded hover:bg-gray-700 transition duration-200">

                Proveedores

            </a>

            <a href="#"
               class="block px-4 py-2 rounded hover:bg-gray-700 transition duration-200">

                Compras

            </a>

        </div>

        {{-- VENTAS --}}
        <div>

            <p class="text-gray-400 text-xs uppercase mt-5 mb-2">
                Ventas
            </p>

            <a href="#"
               class="block px-4 py-2 rounded hover:bg-gray-700 transition duration-200">

                Clientes

            </a>

            <a href="#"
               class="block px-4 py-2 rounded hover:bg-gray-700 transition duration-200">

                Ventas POS

            </a>

            <a href="#"
               class="block px-4 py-2 rounded hover:bg-gray-700 transition duration-200">

                Caja

            </a>

        </div>

    </nav>

</aside>