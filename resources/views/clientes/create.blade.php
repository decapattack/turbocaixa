<x-layouts.app>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold text-dark mb-0">
                {{ __('Cadastrar Novo Cliente') }}
            </h2>
            <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Voltar
            </a>
        </div>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-md-12">
            <x-ui.card titulo="Dados do Cliente">
                <form action="{{ route('clientes.store') }}" method="POST">
                    @csrf
                    @include('clientes.partials.form', ['cliente' => null])
                    
                    <div class="d-flex justify-content-end mt-4">
                        <x-ui.botao tipo="submit" icone="save">Salvar Cliente</x-ui.botao>
                    </div>
                </form>
            </x-ui.card>
        </div>
    </div>
</x-layouts.app>
