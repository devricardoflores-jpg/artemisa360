@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold text-gray-800 mb-6">

    Nuevo Producto

</h1>

<div class="bg-white rounded-2xl shadow p-6">

    <form
        action="{{ route('productos.store') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        @include('inventario.productos.form')

    </form>

</div>

@endsection