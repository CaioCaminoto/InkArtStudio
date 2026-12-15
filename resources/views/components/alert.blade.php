@props(['tipo' => 'info'])

@php
    $cores = match($tipo) {
        'erro' => ['borda' => '#8c2626', 'fundo' => '#f8e6e6', 'texto' => '#751a1a'],
        'sucesso' => ['borda' => '#25281e', 'fundo' => '#e5ede7', 'texto' => '#1b4d27'],
        default => ['borda' => '#b89f72', 'fundo' => '#f2eadc', 'texto' => '#3d3935'],
    };
@endphp

<div style="border-left: 4px solid {{ $cores['borda'] }}; background: {{ $cores['fundo'] }}; color: {{ $cores['texto'] }}; padding: 0.85rem 1.1rem; margin-bottom: 1.25rem; font-size: 0.9rem;">
    {{ $slot }}
</div>