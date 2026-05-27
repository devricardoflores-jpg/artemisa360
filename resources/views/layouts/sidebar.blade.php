<header
    x-data="{ mobileMenu: false }"
    class="fixed top-4 left-4 right-4 z-50
           bg-gradient-to-r from-gray-900/95 to-gray-800/95
           backdrop-blur-md
           text-white
           rounded-2xl
           shadow-2xl
           border border-gray-700">

    {{-- SUPERIOR --}}
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-700">

        {{-- IZQUIERDA --}}
        <div class="flex items-center gap-4">

            {{-- BOTON HAMBURGUESA --}}
            <button
                @click="mobileMenu = !mobileMenu"
                class="md:hidden p-2 rounded-lg hover:bg-gray-700 transition">

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-6 h-6"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16"/>

                </svg>

            </button>

            {{-- LOGO --}}
            <div>

                <h1 class="text-2xl font-extrabold tracking-wide">
                    Artemisa360
                </h1>

                <p class="text-xs text-gray-400">
                    ERP Multisucursal
                </p>

            </div>

        </div>

        {{-- USUARIO --}}
        <div x-data="{ open: false }" class="relative">

            {{-- BOTON USUARIO --}}
            <button
                @click="open = !open"
                class="flex items-center gap-4 hover:bg-gray-700/60 px-3 py-2 rounded-xl transition">

                {{-- FOTO --}}
                <div>

                    @if(auth()->user()->foto)

                        <img
                            src="{{ asset('storage/' . auth()->user()->foto) }}"
                            class="w-12 h-12 rounded-full object-cover border-2 border-gray-700 shadow">

                    @else

                        <img
                            src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=111827&color=ffffff&size=128"
                            class="w-12 h-12 rounded-full border-2 border-gray-700 shadow">

                    @endif

                </div>

                {{-- DATOS --}}
                <div class="text-left hidden sm:block">

                    <h2 class="text-sm font-bold leading-tight">
                        {{ auth()->user()->name }}
                    </h2>

                    <p class="text-xs text-gray-400">

                        @foreach(auth()->user()->roles as $rol)
                            {{ $rol->name }}
                        @endforeach

                    </p>

                </div>

                {{-- FLECHA --}}
                <svg
                    :class="open ? 'rotate-180' : ''"
                    class="w-4 h-4 transition-transform duration-200"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 9l-7 7-7-7" />

                </svg>

            </button>

            {{-- MENU USUARIO --}}
            <div
                x-show="open"
                @click.away="open = false"
                x-transition
                class="absolute right-0 mt-3 w-64 bg-gray-800 border border-gray-700 rounded-2xl shadow-2xl overflow-hidden z-50">

                {{-- INFO --}}
                <div class="px-4 py-3 border-b border-gray-700">

                    <p class="text-sm font-bold">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-xs text-gray-400">
                        {{ auth()->user()->email }}
                    </p>

                </div>

                {{-- PERFIL --}}
                <a href="#"
                   class="block px-4 py-3 hover:bg-gray-700 transition text-sm">

                    Ver datos personales

                </a>

                {{-- LOGOUT --}}
                <form method="POST" action="{{ route('logout') }}">

                    @csrf

                    <button
                        type="submit"
                        class="w-full text-left px-4 py-3 hover:bg-red-600 transition text-sm">

                        Salir

                    </button>

                </form>

            </div>

        </div>

    </div>

    {{-- MENU DESKTOP --}}
    <nav class="hidden md:flex items-center gap-2 px-4 py-2 overflow-visible relative">

        {{-- DASHBOARD --}}
        <a href="{{ route('dashboard') }}"
           class="px-4 py-2 rounded-lg hover:bg-gray-700 transition whitespace-nowrap">

            Dashboard

        </a>

        {{-- SEGURIDAD --}}
        <div x-data="{ open: false }" class="relative">

            <button
                @click="open = !open"
                class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-700 transition whitespace-nowrap">

                Seguridad

                <svg
                    :class="open ? 'rotate-180' : ''"
                    class="w-4 h-4 transition-transform duration-200"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 9l-7 7-7-7" />

                </svg>

            </button>

            <div
                x-show="open"
                @click.away="open = false"
                x-transition
                class="absolute top-full left-0 mt-2 w-52 bg-gray-800 rounded-xl shadow-2xl border border-gray-700 z-[9999] py-2">

                <a href="{{ route('usuarios.index') }}"
                   class="block px-4 py-2 hover:bg-gray-700">

                    Usuarios

                </a>

                <a href="{{ route('roles.index') }}"
                   class="block px-4 py-2 hover:bg-gray-700">

                    Roles

                </a>

                <a href="{{ route('permisos.index') }}"
                   class="block px-4 py-2 hover:bg-gray-700">

                    Permisos

                </a>

            </div>

        </div>

        {{-- CONFIGURACION --}}
        <div x-data="{ open: false }" class="relative">

            <button
                @click="open = !open"
                class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-700 transition whitespace-nowrap">

                Configuración

                <svg
                    :class="open ? 'rotate-180' : ''"
                    class="w-4 h-4 transition-transform duration-200"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 9l-7 7-7-7" />

                </svg>

            </button>

            <div
                x-show="open"
                @click.away="open = false"
                x-transition
                class="absolute left-0 mt-2 w-52 bg-gray-800 rounded-lg shadow-2xl z-50 py-2">

                <a href="{{ route('sucursales.index') }}"
                   class="block px-4 py-2 hover:bg-gray-700">

                    Sucursales

                </a>

            </div>

        </div>

        {{-- INVENTARIO --}}
        <div x-data="{ open: false }" class="relative">

            <button
                @click="open = !open"
                class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-700 transition whitespace-nowrap">

                Inventario

                <svg
                    :class="open ? 'rotate-180' : ''"
                    class="w-4 h-4 transition-transform duration-200"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 9l-7 7-7-7" />

                </svg>

            </button>

            <div
                x-show="open"
                @click.away="open = false"
                x-transition
                class="absolute left-0 mt-2 w-56 bg-gray-800 rounded-lg shadow-2xl z-50 py-2">

                <a href="{{ route('categorias.index') }}"
                   class="block px-4 py-2 hover:bg-gray-700">

                    Categorías

                </a>

                <a href="{{ route('marcas.index') }}"
                   class="block px-4 py-2 hover:bg-gray-700">

                    Marcas

                </a>

                <a href="{{ route('unidades-medida.index') }}"
                   class="block px-4 py-2 hover:bg-gray-700">

                    Unidades Medida

                </a>

                @can('ver productos')

                    <a href="{{ route('productos.index') }}"
                       class="block px-4 py-2 hover:bg-gray-700">

                        Productos

                    </a>

                @endcan

                <a href="#"
                   class="block px-4 py-2 hover:bg-gray-700">

                    Stock

                </a>

                <a href="#"
                   class="block px-4 py-2 hover:bg-gray-700">

                    Kardex

                </a>

            </div>

        </div>

    </nav>

    {{-- MENU MOBILE --}}
    <div
        x-show="mobileMenu"
        x-transition
        class="md:hidden px-4 py-4 border-t border-gray-700 bg-gray-900 rounded-b-2xl space-y-2">

        <a href="{{ route('dashboard') }}"
           class="block px-4 py-3 rounded-lg hover:bg-gray-700">

            Dashboard

        </a>

        <a href="{{ route('usuarios.index') }}"
           class="block px-4 py-3 rounded-lg hover:bg-gray-700">

            Usuarios

        </a>

        <a href="{{ route('roles.index') }}"
           class="block px-4 py-3 rounded-lg hover:bg-gray-700">

            Roles

        </a>

        <a href="{{ route('permisos.index') }}"
           class="block px-4 py-3 rounded-lg hover:bg-gray-700">

            Permisos

        </a>

        <a href="{{ route('categorias.index') }}"
           class="block px-4 py-3 rounded-lg hover:bg-gray-700">

            Categorías

        </a>

        <a href="{{ route('productos.index') }}"
           class="block px-4 py-3 rounded-lg hover:bg-gray-700">

            Productos

        </a>

    </div>

</header>