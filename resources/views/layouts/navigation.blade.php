<aside class="w-72 bg-gradient-to-b from-gray-900 to-gray-800 text-white h-screen shadow-2xl overflow-y-auto flex flex-col">

    {{-- LOGO --}}
    <div class="p-5 border-b border-gray-700 text-center shrink-0">

        <h1 class="text-2xl font-extrabold tracking-wide">
            VENTAS360
        </h1>

        <p class="text-xs text-gray-500">
            ERP Multisucursal
        </p>

    </div>

    {{-- PERFIL --}}
    <div class="p-5 border-b border-gray-700 shrink-0">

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

            {{-- DATOS --}}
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

    {{-- MENU --}}
    <nav class="flex-1 p-4 space-y-2 overflow-y-auto">