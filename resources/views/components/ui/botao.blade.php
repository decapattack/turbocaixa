@props(['tipo' => 'button', 'cor' => 'primary', 'icone' => null])

<button type="{{ $tipo }}" class="btn btn-{{ $cor }} {{ $attributes->get('class') }}" {{ $attributes->except('class') }}>
    @if($icone)
        <i class="bi bi-{{ $icone }} me-1"></i>
    @endif
    {{ $slot }}
</button>
