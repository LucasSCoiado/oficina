<div class="card bg-dark text-white border border-secondary rounded-3 shadow-sm mx-auto" style="max-width: 760px;">
    <div class="card-body p-4">
        @php
            $isEdit = isset($cliente);
            // $clienteExistente = old('pessoa_id', $isEdit ? '1' : '0') === '1';
        @endphp
        <h1 class="h3 mb-1">{{ $isEdit ? 'Editar cliente' : 'Adicionar cliente' }}</h1>
        <p class="text-light-emphasis mb-4">Preencha os dados do cliente.</p>

        <form action="{{ $isEdit ? route('clientes.update', $cliente->id) : route('clientes.store') }}" method="POST">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nome" class="form-label">Nome completo</label>
                    <input type="text" id="nome" name="nome" class="form-control @error('nome') is-invalid @enderror"
                        value="{{ old('nome', $isEdit ? $cliente->pessoa->nome : '') }}" maxlength="255" required>
                    @error('nome')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="telefone" class="form-label">Telefone</label>
                    <input type="tel" id="telefone" name="telefone"
                        class="form-control @error('telefone') is-invalid @enderror"
                        value="{{ old('telefone', $isEdit ? $cliente->pessoa->telefone : '') }}" maxlength="255"
                        required>
                    @error('telefone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="cpf" class="form-label">CPF</label>
                    <input type="text" id="cpf" name="cpf" class="form-control @error('cpf') is-invalid @enderror"
                        value="{{ old('cpf', $isEdit ? $cliente->cpf : '')}}" maxlength="255" required>
                    @error('cpf')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" id="email" name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $isEdit ? $cliente->email : '') }}" maxlength="255" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('clientes.index') }}" class="btn btn-outline-light">Cancelar</a>
                <button type="submit"
                    class="btn btn-primary">{{ $isEdit ? 'Salvar alterações' : 'Cadastrar Cliente' }}</button>
            </div>
        </form>
    </div>
</div>