@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold text-gray-800 mb-6">

    Editar Categoría

</h1>

<div class="bg-white rounded-2xl shadow p-6">

    <form action="{{ route('categorias.update', $categoria) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('inventario.categorias.form')

    </form>

</div>

@endsection