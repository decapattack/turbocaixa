<div class="bg-dark text-white offcanvas-lg offcanvas-start sidebar" tabindex="-1" id="sidebarOffcanvas" style="width: 250px;">
    <div class="offcanvas-header border-bottom border-secondary d-lg-none">
        <h5 class="offcanvas-title fw-bold">TurboCaixa ERP</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebarOffcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column p-0">
        <div class="list-group list-group-flush w-100">
            <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action bg-dark text-white border-secondary {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <!-- Links futuros do ERP -->
            <a href="{{ route('clientes.index') }}" class="list-group-item list-group-item-action bg-dark text-white border-secondary {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
                <i class="bi bi-people me-2"></i> Clientes
            </a>
            <a href="{{ route('categorias.index') }}" class="list-group-item list-group-item-action bg-dark text-white border-secondary {{ request()->routeIs('categorias.*') ? 'active' : '' }}">
                <i class="bi bi-tags me-2"></i> Categorias
            </a>
            <a href="{{ route('produtos.index') }}" class="list-group-item list-group-item-action bg-dark text-white border-secondary {{ request()->routeIs('produtos.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam me-2"></i> Produtos
            </a>
            <a href="{{ route('pedidos.index') }}" class="list-group-item list-group-item-action bg-dark text-white border-secondary {{ request()->routeIs('pedidos.*') ? 'active' : '' }}">
                <i class="bi bi-cart me-2"></i> Pedidos
            </a>
            <a href="{{ route('relatorios.index') }}" class="list-group-item list-group-item-action bg-dark text-white border-secondary {{ request()->routeIs('relatorios.*') ? 'active' : '' }}">
                <i class="bi bi-graph-up me-2"></i> Relatórios
            </a>
            <a href="{{ route('configuracoes.index') }}" class="list-group-item list-group-item-action bg-dark text-white border-secondary {{ request()->routeIs('configuracoes.*') ? 'active' : '' }}">
                <i class="bi bi-gear me-2"></i> Configurações
            </a>
        </div>
        
        <div class="mt-auto p-3 d-lg-none border-top border-secondary">
            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-person-circle fs-4 me-2"></i>
                <div>
                    <div class="fw-bold">{{ Auth::user()->name }}</div>
                    <div class="small text-muted">{{ Auth::user()->email }}</div>
                </div>
            </div>
            <a href="{{ route('profile.edit') }}" class="btn btn-outline-light btn-sm w-100 mb-2">Meu Perfil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm w-100">Sair</button>
            </form>
        </div>
    </div>
</div>
