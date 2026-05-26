@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold text-gray-800 mb-6">

    Dashboard ERP

</h1>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6">

    <div class="bg-white rounded-2xl shadow p-6">

        <h2 class="text-gray-500">
            Ventas Hoy
        </h2>

        <p class="text-3xl font-bold mt-2">
            S/ 0.00
        </p>

    </div>

    <div class="bg-white rounded-2xl shadow p-6">

        <h2 class="text-gray-500">
            Productos
        </h2>

        <p class="text-3xl font-bold mt-2">
            0
        </p>

    </div>

    <div class="bg-white rounded-2xl shadow p-6">

        <h2 class="text-gray-500">
            Clientes
        </h2>

        <p class="text-3xl font-bold mt-2">
            0
        </p>

    </div>

    <div class="bg-white rounded-2xl shadow p-6">

        <h2 class="text-gray-500">
            Stock Bajo
        </h2>

        <p class="text-3xl font-bold mt-2 text-red-500">
            0
        </p>

    </div>

</div>

@endsection