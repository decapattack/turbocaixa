@props(['nome', 'rotulo', 'tipo' => 'text', 'valor' => '', 'obrigatorio' => false])

<div class="mb-3">
    <label for="{{ $nome }}" class="form-label">
        {{ $rotulo }} @if($obrigatorio) <span class="text-danger">*</span> @endif
    </label>
    <input 
        type="{{ $tipo }}" 
        class="form-control @error($nome) is-invalid @enderror" 
        id="{{ $nome }}" 
        name="{{ $nome }}" 
        value="{{ old($nome, $valor) }}" 
        {{ $obrigatorio ? 'required' : '' }}
        {{ $attributes }}
    >
    @error($nome)
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>
