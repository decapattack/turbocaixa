<x-layouts.app>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold text-dark mb-0">
                {{ __('Editar Produto') }}: {{ $produto->nome }}
            </h2>
            <a href="{{ route('produtos.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Voltar
            </a>
        </div>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-md-12">
            <x-ui.card titulo="Dados do Produto">
                <form action="{{ route('produtos.update', $produto) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    @include('produtos.partials.form', ['produto' => $produto])
                    
                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Atualizar Produto
                        </button>
                    </div>
                </form>
            </x-ui.card>
        </div>
    </div>
</x-layouts.app>
