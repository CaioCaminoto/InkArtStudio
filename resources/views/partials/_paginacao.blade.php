{{-- paginacao simples: anterior / pagina X de Y / proxima --}}
@if($pagina->hasPages())
    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 18px;">
        @if($pagina->onFirstPage())
            <span class="btn btn-cinza btn-pequeno" style="opacity: 0.4;">← Anterior</span>
        @else
            <a href="{{ $pagina->previousPageUrl() }}" class="btn btn-cinza btn-pequeno">← Anterior</a>
        @endif

        <span class="muted">Página {{ $pagina->currentPage() }} de {{ $pagina->lastPage() }} ({{ $pagina->total() }} registros)</span>

        @if($pagina->hasMorePages())
            <a href="{{ $pagina->nextPageUrl() }}" class="btn btn-cinza btn-pequeno">Próxima →</a>
        @else
            <span class="btn btn-cinza btn-pequeno" style="opacity: 0.4;">Próxima →</span>
        @endif
    </div>
@endif
