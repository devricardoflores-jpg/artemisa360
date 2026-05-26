<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistema Ventas</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-100">

    <div class="flex h-screen overflow-hidden">

        {{-- SIDEBAR --}}
        @include('layouts.sidebar')

        <div class="flex-1 flex flex-col overflow-hidden">

            {{-- NAVBAR --}}
            @include('layouts.navbar')

            {{-- CONTENIDO --}}
            <main class="flex-1 overflow-x-hidden overflow-y-auto p-6">

                @yield('content')

            </main>

        </div>

    </div>

</body>
</html>