@extends('layout.main-layout')
@section('content')
    <main class="container py-4">
        @include('carros.navbar')
        @include('carros.form', ['carro' => $carro, 'clientes' => $clientes])
    </main>
@endsection