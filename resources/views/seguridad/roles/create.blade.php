@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold text-gray-800 mb-6">

    Nuevo Rol

</h1>

<div class="bg-white rounded-2xl shadow p-6">

    <form action="{{ route('roles.store') }}"
          method="POST">

        @csrf

        @include('seguridad.roles.form')

    </form>

</div>

@endsection