@props(['titulo' => null, 'rodape' => null])

<div class="card shadow-sm mb-4">
    @if($titulo)
        <div class="card-header bg-white py-3">
            <h5 class="card-title mb-0 fw-bold">{{ $titulo }}</h5>
        </div>
    @endif
    
    <div class="card-body">
        {{ $slot }}
    </div>
    
    @if($rodape)
        <div class="card-footer bg-light">
            {{ $rodape }}
        </div>
    @endif
</div>
