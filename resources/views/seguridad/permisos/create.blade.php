@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold text-gray-800 mb-6">

    Nuevo Permiso

</h1>

<div class="bg-white rounded-2xl shadow p-6">

    <form action="{{ route('permisos.store') }}"
          method="POST">

        @csrf

        @include('seguridad.permisos.form')

    </form>

</div>

@endsection