@extends('layout.main-layout')
@section('content')
    <main class=" container py-4 text-white">
        @include('clientes.navbar')

        @include('clientes.servicos.form')
    </main>
@endsection