@props(['status'])

{{-- etiqueta para status do agendamento e para item ativo/inativo --}}
@php
    $cor = match($status) {
        'CONFIRMADO', 'ATIVO' => ['#d4e6d8', '#1b4d27'],
        'PENDENTE' => ['#f3e5ab', '#6e5209'],
        'CONCLUIDO' => ['#d6e4f0', '#193b5e'],
        'CANCELADO', 'INATIVO' => ['#f2d4d4', '#751a1a'],
        default => ['#eae3d7', '#3d3935'],
    };
@endphp

<span class="badge" style="background: {{ $cor[0] }}; color: {{ $cor[1] }};">
    {{ $status }}
</span>