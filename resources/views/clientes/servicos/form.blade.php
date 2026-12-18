<div class="card bg-dark text-white border border-secondary rounded-3 shadow-sm mx-auto" style="max-width: 760px;">
    <div class="card-body p-4">
        @php
            $isEdit = isset($servico);
        @endphp
        <h1 class="h3 mb-1">{{ $isEdit ? 'Editar serviço' : 'Adicionar serviço' }}</h1>
        <p class="text-light-emphasis mb-4">
            {{ $isEdit ? 'Atualize os dados do serviço.' : 'Preencha os dados do serviço.' }}
        </p>
        <form action="{{ $isEdit ? route('servicos.update', ['id' => $servico->id]) : route('servicos.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <h3>Carro</h3>
                <div class="col-md-6">
                    <label for="carro" class="form-label">Carro</label>
                    <input type="text" id="carro" name="carro" class="form-control @error('carro') is-invalid @enderror"
                        value="{{ old('carro', $isEdit ? $servico->carro->modelo : '') }}" maxlength="255" required>
                    @error('carro')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="placa" class="form-label">Placa</label>
                    <input type="text" id="placa" name="placa" class="form-control @error('placa') is-invalid @enderror"
                        value="{{ old('placa', $isEdit ? $servico->carro->placa : '') }}" maxlength="7" required>
                    @error('placa')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="ano" class="form-label">Ano</label>
                    <input type="number" id="ano" name="ano" class="form-control @error('ano') is-invalid @enderror"
                        value="{{ old('ano', $isEdit ? $servico->carro->ano : '') }}" min="1000" max="9999" step="1" required>
                    @error('ano')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <hr>
            <div class="row g-3">
                <h3>Serviço</h3>

                <div class="col-md-6">
                    <label for="valor" class="form-label">Valor</label>
                    <input type="number" id="valor" name="valor"
                        class="form-control @error('valor') is-invalid @enderror"
                        value="{{ old('valor', $isEdit ? $servico->valor_total : '') }}" step="0.01"
                        min="0" required>
                    @error('valor')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label for="descricao" class="form-label">Descrição</label>
                    <textarea id="descricao" name="descricao"
                        class="form-control @error('descricao') is-invalid @enderror" maxlength="255"
                        required>{{ old('descricao', $isEdit ? $servico->descricao : '') }}</textarea>
                    @error('descricao')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="funcionario_id" class="form-label">Funcionário</label>
                    <select name="funcionario_id" id="funcionario_id"
                        class="form-select @error('funcionario_id') is-invalid @enderror" required>
                        <option value="">Selecione um funcionário</option>
                        @foreach ($funcionarios as $funcionario)
                            <option value="{{ $funcionario->id }}"
                                @selected(old('funcionario_id', $isEdit ? $servico->funcionario_id : null) == $funcionario->id)>
                                {{ $funcionario->nome }} — {{ $funcionario->cargo }}
                            </option>
                        @endforeach
                    </select>
                    @error('funcionario_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="oficina_id" class="form-label">Oficina</label>
                    <select name="oficina_id" id="oficina_id"
                        class="form-select @error('oficina_id') is-invalid @enderror" required>
                        <option value="">Selecione uma oficina</option>
                        @foreach ($oficinas as $oficina)
                            <option value="{{ $oficina->id }}"
                                @selected(old('oficina_id', $isEdit ? $servico->oficina_id : null) == $oficina->id)>
                                {{ $oficina->nome }}
                            </option>
                        @endforeach
                    </select>
                    @error('oficina_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <hr>
                <div class="row g-3">

                    <h3>Cliente</h3>
                    <div class="col-md-6">
                        <label for="cliente_id" class="form-label">Cliente</label>
                        <select name="cliente_id" id="cliente_id"
                            class="form-select @error('cliente_id') is-invalid @enderror" required>
                            <option value="">Selecione um cliente</option>
                            @foreach ($clientes as $cliente)
                                <option value="{{ $cliente->id }}"
                                    @selected(old('cliente_id', $isEdit ? $servico->carro->cliente_id : null) == $cliente->id)>
                                    {{ $cliente->pessoa?->nome ?? 'Cliente #' . $cliente->id }}
                                </option>
                            @endforeach
                        </select>
                        @error('cliente_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('servicos') }}" class="btn btn-outline-light">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
        </form>
    </div>
</div>