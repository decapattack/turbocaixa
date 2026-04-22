<x-layouts.app>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold text-dark mb-0">
                {{ __('Editar Categoria') }}: {{ $categoria->nome }}
            </h2>
            <a href="{{ route('categorias.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Voltar
            </a>
        </div>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-md-10">
            <x-ui.card titulo="Dados da Categoria">
                <form action="{{ route('categorias.update', $categoria) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    @include('categorias.partials.form', ['categoria' => $categoria])
                    
                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Atualizar Categoria
                        </button>
                    </div>
                </form>
            </x-ui.card>
        </div>
    </div>
</x-layouts.app>
