@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold text-gray-800 mb-6">

    Editar Unidad de Medida

</h1>

<div class="bg-white rounded-2xl shadow p-6">

    <form action="{{ route('unidades-medida.update', $unidad) }}"
          method="POST">

        @csrf
        @method('PUT')

        @include('inventario.unidades.form')

    </form>

</div>

@endsection