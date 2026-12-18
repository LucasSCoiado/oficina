@extends('layout.main-layout')
@section('content')
    <main class="container py-4 text-white">
        @include("clientes.navbar")
        <hr>
        <div class="container mt-4">
            <div class="card bg-dark text-white border border-secondary rounded-3 shadow-sm p-3">

                <div class="row">

                    <!-- Dados do Cliente -->
                    <div class="col-md-5 border-end border-secondary">
                        <div class="card-body">
                            <h5 class="card-title mb-3">
                                {{ $cliente->pessoa->nome }}
                            </h5>

                            <p class="card-text">
                                <small class="text-light-emphasis">
                                    CPF: {{ $cliente->cpf }}
                                </small>
                            </p>

                            <p class="card-text">
                                <small class="text-light-emphasis">
                                    Telefone: {{ $cliente->pessoa->telefone }}
                                </small>
                            </p>

                            <p class="card-text">
                                <small class="text-light-emphasis">
                                    E-mail: {{ $cliente->email }}
                                </small>
                            </p>
                        </div>
                    </div>

                    <!-- Carros -->
                    <div class="col-md-7">
                        <div class="card-body">
                            <h6 class="card-title mb-3">Carros</h6>

                            @forelse ($carros as $carro)
                                <div class="border border-secondary rounded-3 p-3 mb-3">

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="mb-2">
                                                <strong>Marca:</strong> {{ $carro->marca }}
                                            </p>

                                            <p class="mb-2">
                                                <strong>Modelo:</strong> {{ $carro->modelo }}
                                            </p>
                                        </div>

                                        <div class="col-md-6">
                                            <p class="mb-2">
                                                <strong>Ano:</strong> {{ $carro->ano }}
                                            </p>

                                            <p class="mb-2">
                                                <strong>Descrição:</strong>
                                                {{ $carro->descricao ?? 'Não informada' }}
                                            </p>
                                        </div>
                                    </div>

                                </div>
                            @empty
                                <p class="card-text">
                                    Nenhum carro pertence a este cliente.
                                </p>
                            @endforelse
                        </div>
                    </div>

                </div>
            </div>

            <a href="javascript:history.back()" class="btn btn-secondary bg-dark mt-3">
                Voltar
            </a>
        </div>
    </main>
@endsection