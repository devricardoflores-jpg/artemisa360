@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold text-gray-800 mb-6">

    Nueva Categoría

</h1>

<div class="bg-white rounded-2xl shadow p-6">

    <form action="{{ route('categorias.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @include('inventario.categorias.form')

    </form>

</div>

@endsection