@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold text-gray-800 mb-6">

    Editar Marca

</h1>

<div class="bg-white rounded-2xl shadow p-6">

    <form action="{{ route('marcas.update', $marca) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('inventario.marcas.form')

    </form>

</div>

@endsection