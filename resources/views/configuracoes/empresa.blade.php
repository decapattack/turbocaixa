<x-layouts.app>
    <x-slot name="header">
        <h2 class="h4 font-weight-bold text-dark mb-0">
            {{ __('Configurações da Empresa') }}
        </h2>
    </x-slot>

    @if(session('sucesso'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('sucesso') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-12">
            <x-ui.card titulo="Dados Cadastrais">
                <form action="{{ route('configuracoes.atualizar') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-4 text-center mb-4">
                            <div class="mb-3">
                                @if($empresa && $empresa->logo)
                                    <img src="{{ Storage::url($empresa->logo) }}" alt="Logo" class="img-thumbnail mb-2" style="max-height: 150px;">
                                @else
                                    <div class="bg-light border rounded d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 150px; height: 150px;">
                                        <i class="bi bi-image text-muted fs-1"></i>
                                    </div>
                                @endif
                                <label for="logo" class="form-label d-block">Logotipo da Empresa</label>
                                <input type="file" class="form-control form-control-sm @error('logo') is-invalid @enderror" id="logo" name="logo">
                                @error('logo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <x-ui.form-input nome="cnpj" rotulo="CNPJ" :valor="$empresa?->cnpj" :obrigatorio="true" placeholder="00.000.000/0000-00" />
                                </div>
                                <div class="col-md-6">
                                    <x-ui.form-input nome="razao_social" rotulo="Razão Social" :valor="$empresa?->razao_social" :obrigatorio="true" />
                                </div>
                                <div class="col-md-6">
                                    <x-ui.form-input nome="nome_fantasia" rotulo="Nome Fantasia" :valor="$empresa?->nome_fantasia" />
                                </div>
                                <div class="col-md-3">
                                    <x-ui.form-input nome="inscricao_estadual" rotulo="Inscrição Estadual" :valor="$empresa?->inscricao_estadual" />
                                </div>
                                <div class="col-md-3">
                                    <x-ui.form-input nome="inscricao_municipal" rotulo="Inscrição Municipal" :valor="$empresa?->inscricao_municipal" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h5 class="mb-3 fw-bold">Contato e Localização</h5>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <x-ui.form-input nome="email" rotulo="E-mail" tipo="email" :valor="$empresa?->email" />
                        </div>
                        <div class="col-md-4">
                            <x-ui.form-input nome="telefone" rotulo="Telefone" :valor="$empresa?->telefone" />
                        </div>
                        <div class="col-md-4">
                            <x-ui.form-input nome="celular" rotulo="Celular" :valor="$empresa?->celular" />
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-3">
                            <x-ui.form-input nome="cep" rotulo="CEP" :valor="$empresa?->cep" id="cep" />
                        </div>
                        <div class="col-md-6">
                            <x-ui.form-input nome="logradouro" rotulo="Logradouro" :valor="$empresa?->logradouro" id="logradouro" />
                        </div>
                        <div class="col-md-3">
                            <x-ui.form-input nome="numero" rotulo="Número" :valor="$empresa?->numero" />
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-4">
                            <x-ui.form-input nome="bairro" rotulo="Bairro" :valor="$empresa?->bairro" id="bairro" />
                        </div>
                        <div class="col-md-4">
                            <x-ui.form-input nome="cidade" rotulo="Cidade" :valor="$empresa?->cidade" id="cidade" />
                        </div>
                        <div class="col-md-4">
                            <x-ui.form-input nome="estado" rotulo="Estado" :valor="$empresa?->estado" id="estado" maxlength="2" />
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <x-ui.botao tipo="submit" icone="save">Salvar Alterações</x-ui.botao>
                    </div>
                </form>
            </x-ui.card>
        </div>
    </div>

    @push('scripts')
    <script>
        // Simples busca de CEP (opcional conforme pedido)
        document.getElementById('cep').addEventListener('blur', function() {
            let cep = this.value.replace(/\D/g, '');
            if (cep.length === 8) {
                fetch(`https://viacep.com.br/ws/${cep}/json/`)
                    .then(response => response.json())
                    .then(data => {
                        if (!data.erro) {
                            document.getElementById('logradouro').value = data.logradouro;
                            document.getElementById('bairro').value = data.bairro;
                            document.getElementById('cidade').value = data.localidade;
                            document.getElementById('estado').value = data.uf;
                        }
                    });
            }
        });
    </script>
    @endpush
</x-layouts.app>
