{{-- paginacao simples: anterior / pagina X de Y / proxima --}}
@if($pagina->hasPages())
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; margin-top: 1.25rem;">
        @if($pagina->onFirstPage())
            <span class="btn btn-secondary" style="padding: 0.35rem 0.75rem; font-size: 0.7rem; opacity: 0.4; cursor: default;">← Anterior</span>
        @else
            <a href="{{ $pagina->previousPageUrl() }}" class="btn btn-secondary" style="padding: 0.35rem 0.75rem; font-size: 0.7rem;">← Anterior</a>
        @endif

        <span class="helper-text">
            Página {{ $pagina->currentPage() }} de {{ $pagina->lastPage() }} ({{ $pagina->total() }} registros)
        </span>

        @if($pagina->hasMorePages())
            <a href="{{ $pagina->nextPageUrl() }}" class="btn btn-secondary" style="padding: 0.35rem 0.75rem; font-size: 0.7rem;">Próxima →</a>
        @else
            <span class="btn btn-secondary" style="padding: 0.35rem 0.75rem; font-size: 0.7rem; opacity: 0.4; cursor: default;">Próxima →</span>
        @endif
    </div>
@endif