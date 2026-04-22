<div class="row">
    <div class="col-md-8">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="sku" class="form-label fw-bold">SKU / Código <span class="text-danger">*</span></label>
                <input type="text" name="sku" id="sku" class="form-control @error('sku') is-invalid @enderror" value="{{ old('sku', $produto->sku ?? '') }}" required>
                @error('sku')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-8 mb-3">
                <label for="nome" class="form-label fw-bold">Nome do Produto <span class="text-danger">*</span></label>
                <input type="text" name="nome" id="nome" class="form-control @error('nome') is-invalid @enderror" value="{{ old('nome', $produto->nome ?? '') }}" required>
                @error('nome')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label for="categoria_id" class="form-label fw-bold">Categoria</label>
                <select name="categoria_id" id="categoria_id" class="form-select @error('categoria_id') is-invalid @enderror">
                    <option value="">Nenhuma</option>
                    @foreach($categorias as $cat)
                        <option value="{{ $cat->id }}" {{ (old('categoria_id', $produto->categoria_id ?? '') == $cat->id) ? 'selected' : '' }}>
                            {{ $cat->nome }}
                        </option>
                    @endforeach
                </select>
                @error('categoria_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-3 mb-3">
                <label for="unidade" class="form-label fw-bold">Unidade <span class="text-danger">*</span></label>
                <select name="unidade" id="unidade" class="form-select @error('unidade') is-invalid @enderror" required>
                    @foreach(['UN' => 'Unidade', 'KG' => 'Quilo', 'MT' => 'Metro', 'CX' => 'Caixa', 'LT' => 'Litro'] as $val => $label)
                        <option value="{{ $val }}" {{ (old('unidade', $produto->unidade ?? 'UN') == $val) ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('unidade')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3 mb-3">
                <label for="ativo" class="form-label fw-bold">Status</label>
                <select name="ativo" id="ativo" class="form-select">
                    <option value="1" {{ (old('ativo', $produto->ativo ?? 1) == 1) ? 'selected' : '' }}>Ativo</option>
                    <option value="0" {{ (old('ativo', $produto->ativo ?? 1) == 0) ? 'selected' : '' }}>Inativo</option>
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label for="preco_custo" class="form-label fw-bold">Preço Custo (R$) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="preco_custo" id="preco_custo" class="form-control @error('preco_custo') is-invalid @enderror" value="{{ old('preco_custo', $produto->preco_custo ?? '0.00') }}" required>
                @error('preco_custo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label for="preco_venda" class="form-label fw-bold">Preço Venda (R$) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="preco_venda" id="preco_venda" class="form-control @error('preco_venda') is-invalid @enderror" value="{{ old('preco_venda', $produto->preco_venda ?? '0.00') }}" required>
                @error('preco_venda')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label for="estoque_minimo" class="form-label fw-bold">Estoque Mínimo <span class="text-danger">*</span></label>
                <input type="number" step="0.0001" name="estoque_minimo" id="estoque_minimo" class="form-control @error('estoque_minimo') is-invalid @enderror" value="{{ old('estoque_minimo', $produto->estoque_minimo ?? '0.0000') }}" required>
                @error('estoque_minimo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12 mb-3">
                <label for="descricao" class="form-label fw-bold">Descrição</label>
                <textarea name="descricao" id="descricao" rows="4" class="form-control @error('descricao') is-invalid @enderror">{{ old('descricao', $produto->descricao ?? '') }}</textarea>
                @error('descricao')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <label class="form-label fw-bold">Imagem do Produto</label>
        <div class="card bg-light border-dashed text-center p-3 mb-3" style="min-height: 200px; border: 2px dashed #dee2e6;">
            <img id="preview" src="{{ isset($produto) ? $produto->imagem_url : asset('images/no-image.png') }}" class="img-fluid mb-2 rounded shadow-sm" style="max-height: 250px; display: {{ isset($produto) || old('imagem') ? 'block' : 'none' }}">
            <div id="placeholder" style="display: {{ isset($produto) || old('imagem') ? 'none' : 'block' }}">
                <i class="bi bi-image text-muted" style="font-size: 4rem;"></i>
                <p class="text-muted small">Arraste uma imagem ou clique para selecionar</p>
            </div>
            <input type="file" name="imagem" id="imagem" class="form-control mt-2 @error('imagem') is-invalid @enderror" onchange="previewImage(this)">
            @error('imagem')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    var preview = document.getElementById('preview');
    var placeholder = document.getElementById('placeholder');
    
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            placeholder.style.display = 'none';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
