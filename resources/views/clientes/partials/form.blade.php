<div class="row mb-3">
    <div class="col-md-3">
        <label for="tipo" class="form-label fw-bold">Tipo de Cliente <span class="text-danger">*</span></label>
        <select name="tipo" id="tipo" class="form-select @error('tipo') is-invalid @enderror" required>
            <option value="PF" {{ (old('tipo', $cliente?->tipo) == 'PF') ? 'selected' : '' }}>Pessoa Física (PF)</option>
            <option value="PJ" {{ (old('tipo', $cliente?->tipo) == 'PJ') ? 'selected' : '' }}>Pessoa Jurídica (PJ)</option>
        </select>
        @error('tipo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <x-ui.form-input nome="documento" rotulo="CPF/CNPJ" :valor="$cliente?->documento" :obrigatorio="true" id="documento" />
    </div>
    <div class="col-md-5">
        <x-ui.form-input nome="nome" rotulo="Nome/Razão Social" :valor="$cliente?->nome" :obrigatorio="true" id="nome_razao" />
    </div>
</div>

<div class="row mb-3 pj-only" style="{{ old('tipo', $cliente?->tipo) == 'PJ' ? '' : 'display: none;' }}">
    <div class="col-md-6">
        <x-ui.form-input nome="nome_fantasia" rotulo="Nome Fantasia" :valor="$cliente?->nome_fantasia" />
    </div>
    <div class="col-md-6">
        <x-ui.form-input nome="inscricao_estadual" rotulo="Inscrição Estadual" :valor="$cliente?->inscricao_estadual" />
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-4">
        <x-ui.form-input nome="email" rotulo="E-mail" tipo="email" :valor="$cliente?->email" />
    </div>
    <div class="col-md-4">
        <x-ui.form-input nome="telefone" rotulo="Telefone" :valor="$cliente?->telefone" id="telefone" />
    </div>
    <div class="col-md-4">
        <x-ui.form-input nome="celular" rotulo="Celular" :valor="$cliente?->celular" id="celular" />
    </div>
</div>

<hr class="my-4">
<h5 class="mb-3 fw-bold">Endereço</h5>

<div class="row mb-3">
    <div class="col-md-3">
        <x-ui.form-input nome="cep" rotulo="CEP" :valor="$cliente?->cep" id="cep" />
    </div>
    <div class="col-md-6">
        <x-ui.form-input nome="logradouro" rotulo="Logradouro" :valor="$cliente?->logradouro" id="logradouro" />
    </div>
    <div class="col-md-3">
        <x-ui.form-input nome="numero" rotulo="Número" :valor="$cliente?->numero" />
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-4">
        <x-ui.form-input nome="complemento" rotulo="Complemento" :valor="$cliente?->complemento" />
    </div>
    <div class="col-md-3">
        <x-ui.form-input nome="bairro" rotulo="Bairro" :valor="$cliente?->bairro" id="bairro" />
    </div>
    <div class="col-md-3">
        <x-ui.form-input nome="cidade" rotulo="Cidade" :valor="$cliente?->cidade" id="cidade" />
    </div>
    <div class="col-md-2">
        <x-ui.form-input nome="estado" rotulo="UF" :valor="$cliente?->estado" id="estado" maxlength="2" />
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-12">
        <div class="form-check form-switch mt-2">
            <input type="hidden" name="ativo" value="0">
            <input class="form-check-input" type="checkbox" name="ativo" id="ativo" value="1" {{ old('ativo', $cliente?->ativo ?? true) ? 'checked' : '' }}>
            <label class="form-check-input-label fw-bold" for="ativo">Cliente Ativo</label>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jquery-mask-plugin@1.14.16/dist/jquery.mask.min.js"></script>
<script>
    $(document).ready(function() {
        const aplicarMascaras = () => {
            const tipo = $('#tipo').val();
            const doc = $('#documento');
            
            if (tipo === 'PF') {
                doc.mask('000.000.000-00', {reverse: true});
                $('.pj-only').hide();
                $('#nome_razao').prev('label').text('Nome Completo *');
            } else {
                doc.mask('00.000.000/0000-00', {reverse: true});
                $('.pj-only').show();
                $('#nome_razao').prev('label').text('Razão Social *');
            }
        };

        $('#tipo').on('change', function() {
            $('#documento').val('');
            aplicarMascaras();
        });

        $('#telefone').mask('(00) 0000-0000');
        $('#celular').mask('(00) 00000-0000');
        $('#cep').mask('00000-000');

        aplicarMascaras();

        // ViaCEP
        $('#cep').on('blur', function() {
            let cep = $(this).val().replace(/\D/g, '');
            if (cep.length === 8) {
                $.getJSON(`https://viacep.com.br/ws/${cep}/json/`, function(data) {
                    if (!data.erro) {
                        $('#logradouro').val(data.logradouro);
                        $('#bairro').val(data.bairro);
                        $('#cidade').val(data.localidade);
                        $('#estado').val(data.uf);
                        $('#numero').focus();
                    }
                });
            }
        });
    });
</script>
@endpush
