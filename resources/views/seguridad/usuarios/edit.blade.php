@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold text-gray-800 mb-6">

    Editar Usuario

</h1>

<div class="bg-white rounded-2xl shadow p-6">

    <form action="{{ route('usuarios.update', $usuario) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('seguridad.usuarios.form')

    </form>

</div>

@endsection