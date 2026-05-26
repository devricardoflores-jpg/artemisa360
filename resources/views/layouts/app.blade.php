<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistema Ventas</title>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-100 overflow-x-hidden">

    <div class="min-h-screen flex flex-col">

        {{-- MENU --}}
        @include('layouts.sidebar')

        {{-- CONTENIDO --}}
        <main class="flex-1 overflow-y-auto mt-52 md:mt-44 px-4 md:px-6 pb-6">
            
            @yield('content')

        </main>

        {{-- FOOTER --}}
        @include('layouts.footer')

    </div>

</body>
</html>