@props(['status'])

{{-- etiqueta colorida para status do agendamento e para item ativo/inativo --}}
@php
    $cor = match($status) {
        'CONFIRMADO', 'ATIVO' => ['#14532d', '#bbf7d0'],
        'PENDENTE' => ['#713f12', '#fef08a'],
        'CONCLUIDO' => ['#1e3a8a', '#bfdbfe'],
        'CANCELADO', 'INATIVO' => ['#7f1d1d', '#fecaca'],
        default => ['#3f3f46', '#e4e4e7'],
    };
@endphp

<span style="background: {{ $cor[0] }}; color: {{ $cor[1] }}; padding: 3px 10px; border-radius: 4px; font-size: 0.75rem; font-weight: bold;">
    {{ $status }}
</span>
