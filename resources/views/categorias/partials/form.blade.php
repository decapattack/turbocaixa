<div class="row">
    <div class="col-md-6 mb-3">
        <label for="nome" class="form-label fw-bold">Nome da Categoria <span class="text-danger">*</span></label>
        <input type="text" name="nome" id="nome" class="form-control @error('nome') is-invalid @enderror" value="{{ old('nome', $categoria->nome ?? '') }}" required>
        @error('nome')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="pai_id" class="form-label fw-bold">Categoria Pai</label>
        <select name="pai_id" id="pai_id" class="form-select @error('pai_id') is-invalid @enderror">
            <option value="">Nenhuma (Categoria Principal)</option>
            @foreach($categoriasPai as $p)
                <option value="{{ $p->id }}" {{ (old('pai_id', $categoria->pai_id ?? '') == $p->id) ? 'selected' : '' }}>
                    {{ $p->nome }}
                </option>
            @endforeach
        </select>
        @error('pai_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-12 mb-3">
        <label for="descricao" class="form-label fw-bold">Descrição</label>
        <textarea name="descricao" id="descricao" rows="3" class="form-control @error('descricao') is-invalid @enderror">{{ old('descricao', $categoria->descricao ?? '') }}</textarea>
        @error('descricao')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
