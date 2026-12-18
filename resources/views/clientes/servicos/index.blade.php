@extends('layout.main-layout')
@section('content')
    <main class="container py-4 text-white">
        @include("clientes.navbar")
        <hr>
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        <div class="d-flex justify-content-end align-items-center gap-2">

            <form method="GET" class="input-group w-auto">
                <input class="form-control form-control-sm" type="text" name="pesquisa" placeholder="Pesquisar serviço..."
                    value="{{ request('pesquisa') }}" oninput="if(this.value === '') this.form.submit()">
                <button type="submit" class="btn btn-dark text-white">Pesquisar</button>
            </form>
            <a href="{{ route('servicos.create') }}" class="btn btn-primary">Adicionar serviço</a>

        </div>
        <hr>
        <div class="mt-4">
            @if($servicos->isEmpty())
                <div class="alert alert-light text-center" role="alert">
                    Nenhum serviço foi cadastrado.
                </div>
            @elseif(!$servicos->isEmpty())
                @include('clientes.servicos.table-services')
            @endif
        </div>
    </main>
@endsection