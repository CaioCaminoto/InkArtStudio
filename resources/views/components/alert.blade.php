@props(['tipo' => 'info'])

@php
    $cores = match($tipo) {
        'erro' => ['borda' => '#dc2626', 'fundo' => '#450a0a', 'texto' => '#fecaca'],
        'sucesso' => ['borda' => '#16a34a', 'fundo' => '#052e16', 'texto' => '#bbf7d0'],
        default => ['borda' => '#e11d48', 'fundo' => '#4c0519', 'texto' => '#fecdd3'],
    };
@endphp

<div style="border-left: 4px solid {{ $cores['borda'] }}; background: {{ $cores['fundo'] }}; color: {{ $cores['texto'] }}; padding: 12px 16px; border-radius: 4px; margin-bottom: 20px; font-size: 0.9rem;">
    {{ $slot }}
</div>
