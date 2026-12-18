<ul class="list-group list-group-flush gap-3">
    @foreach ($servicos as $servico)
        <li class="list-group-item bg-dark text-white border border-secondary rounded-3 shadow-sm p-3">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div class="flex-grow-1">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                        <h5 class="mb-0">
                            <a class="text-decoration-none text-white" href="#">
                                {{ $servico->numero }} - {{ $servico->carro->modelo }} - {{ $servico->carro->placa }}
                            </a>
                        </h5>
                    </div>
                    <h6 class="mb-0">Oficina: {{ $servico->oficina_id }}</h6>
                    <p class="mb-0 text-light-emphasis">{{ $servico->descricao }}</p>
                    <p class="mb-0 text-light-emphasis">{{ $servico->status }}</p>
                </div>

                <div class="d-flex flex-column align-items-end gap-2">
                    <span class="text-light-emphasis">R${{ $servico->valor_total }}</span>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('servicos.edit', ['id' => $servico->id]) }}"
                            class="btn btn-sm btn-outline-light">Editar</a>

                        <form accept="" action="{{ route('servicoDestroy', ['id' => $servico->id]) }}" method="POST"
                            onsubmit="return confirm('Deseja realmente remover este serviço?')">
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