@extends('layout/main-layout')

@section('content')
    <main class="container py-4 text-white">
        @include('clientes.navbar')

        <hr>

        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        <div class="d-flex justify-content-end align-items-center gap-2">
            @if(!$clientes->isEmpty())
                <form method="GET" class="input-group w-auto">
                    <input class="form-control form-control-sm" type="text" name="pesquisa" placeholder="Pesquisar cliente..."
                        value="{{ request('pesquisa') }}" oninput="if(this.value==='') this.form.submit()">
                    <button type="submit" class="btn btn-dark text-white">Pesquisar</button>
                </form>
            @endif
            <a href="{{ route('clientes.create') }}" class="btn btn-primary">Adicionar cliente</a>
        </div>


        <div class="mt-4">
            @if ($clientes->isEmpty())
                <div class="alert alert-light text-center" role="alert">
                    Nenhum cliente cadastrado.
                    <a href="{{ route('clientes.create') }}" class="btn btn-primary">Adicionar cliente</a>
                </div>
            @else

                <hr>
                <ul class="list-group list-group-flush gap-3">
                    @foreach ($clientes as $cliente)
                        <li class="list-group-item bg-dark text-white border border-secondary rounded-3 shadow-sm p-3">
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="fa-solid fa-user text-primary"></i>
                                        <h5 class="mb-0">
                                            <a class="text-decoration-none text-white"
                                                href="{{ route('cliente.dados', ['id' => $cliente->id])  }}">
                                                {{ $cliente->pessoa->nome ?? 'Nome não informado' }}
                                            </a>
                                        </h5>
                                    </div>
                                    <p class="mb-0 text-light-emphasis">
                                        {{ $cliente->email ?? 'E-mail não informado' }}
                                    </p>
                                </div>

                                <div class="d-flex flex-column align-items-end gap-2">
                                    <span class="text-light-emphasis">{{ $cliente->cpf ?? 'CPF não informado' }}</span>

                                    <div class="d-flex gap-2 flex-wrap">
                                        <a href="{{ route('clientes.editar', ['id' => $cliente->id]) }}"
                                            class="btn btn-sm btn-outline-light">Editar</a>
                                        <form action="{{ route('cliente.destroy', ['id' => $cliente->id]) }}" method="POST"
                                            onsubmit="return confirm('Deseja realmente remover este cliente?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Remover</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </main>
@endsection