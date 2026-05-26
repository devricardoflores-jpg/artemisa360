@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold text-gray-800 mb-6">

    Nueva Unidad de Medida

</h1>

<div class="bg-white rounded-2xl shadow p-6">

    <form action="{{ route('unidades-medida.store') }}"
          method="POST">

        @csrf

        @include('inventario.unidades.form')

    </form>

</div>

@endsection