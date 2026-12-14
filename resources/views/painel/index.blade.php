@extends('layouts.app')

@section('titulo', 'Painel')

@section('conteudo')
    <h2>Olá, {{ auth()->user()->name }}!</h2>

    <div class="grid-stats">
        <x-card-kpi titulo="Clientes" :valor="$totais['clientes']" />
        <x-card-kpi titulo="Itens ativos no catálogo" :valor="$totais['itens_ativos']" cor="#a1a1aa" />
        <x-card-kpi titulo="Sessões pendentes" :valor="$totais['pendentes']" cor="#facc15" />
        <x-card-kpi titulo="Sessões confirmadas" :valor="$totais['confirmados']" cor="#4ade80" />
    </div>

    <div class="card">
        <div class="topo">
            <h3 style="margin: 0;">Próximas sessões</h3>
            <a href="{{ route('agendamentos.create') }}" class="btn">+ Novo agendamento</a>
        </div>

        <table>
            <thead>
                <tr><th>Data</th><th>Horário</th><th>Cliente</th><th>Status</th><th class="direita">Total</th></tr>
            </thead>
            <tbody>
                @forelse($proximos as $agendamento)
                    <tr>
                        <td>{{ $agendamento->inicio->format('d/m/Y') }}</td>
                        <td>{{ $agendamento->inicio->format('H:i') }} – {{ $agendamento->fim->format('H:i') }}</td>
                        <td><a href="{{ route('agendamentos.show', $agendamento) }}" style="color: #fb7185;">{{ $agendamento->cliente->nome }}</a></td>
                        <td><x-badge-status :status="$agendamento->status" /></td>
                        <td class="direita"><x-dinheiro :valor="$agendamento->valor_total" /></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted">Nenhuma sessão marcada a partir de hoje.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
