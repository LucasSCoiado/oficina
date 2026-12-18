<div class="container d-flex justify-content-between mb-4">
    <div class="text-start">
        <h2><i class="fa-solid fa-users"></i> Clientes</h2>
    </div>
    <div class="text-end">
        <a href="{{ route('clientes.index') }}"
            class="btn {{ request()->routeIs('clientes.index') ? 'btn-primary' : 'btn-light' }} mt-2">Clientes</a>
        <a href="{{ route('servicos') }}"
            class="btn {{ request()->routeIs('servicos') ? 'btn-primary' : 'btn-light' }} mt-2">Ordens de
            serviço</a>
        <a href="{{ route('home') }}" class="btn btn-success mt-2">Menu</a>
    </div>
</div>