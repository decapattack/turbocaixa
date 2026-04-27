@if ($paginator->hasPages())
    <nav class="d-flex align-items-center justify-content-between" role="navigation" aria-label="Navegação de páginas">
        <div class="d-flex justify-content-between flex-fill d-sm-none">
            {{-- Mobile view --}}
            @if ($paginator->onFirstPage())
                <span class="btn btn-outline-secondary disabled">Anterior</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-outline-primary">Anterior</a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-outline-primary">Próximo</a>
            @else
                <span class="btn btn-outline-secondary disabled">Próximo</span>
            @endif
        </div>

        <div class="d-none flex-sm-fill d-sm-flex align-items-sm-center justify-content-sm-between">
            <div>
                <p class="small text-muted mb-0">
                    Exibindo de <span class="fw-bold">{{ $paginator->firstItem() }}</span> a <span class="fw-bold">{{ $paginator->lastItem() }}</span> de um total de <span class="fw-bold">{{ $paginator->total() }}</span> resultados
                </p>
            </div>

            <div class="btn-group" role="group">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <span class="btn btn-outline-secondary disabled" aria-disabled="true">Anterior</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-outline-primary" rel="prev">Anterior</a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <span class="btn btn-outline-secondary disabled" aria-disabled="true">{{ $element }}</span>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span class="btn btn-primary active" aria-current="page">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="btn btn-outline-primary">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-outline-primary" rel="next">Próximo</a>
                @else
                    <span class="btn btn-outline-secondary disabled" aria-disabled="true">Próximo</span>
                @endif
            </div>
        </div>
    </nav>
@endif
