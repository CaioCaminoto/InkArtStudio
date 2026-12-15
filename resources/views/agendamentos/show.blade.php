@extends('layouts.app')

@section('titulo', 'Agendamento #' . $agendamento->id)

@section('conteudo')
    <div class="panel-box">
        <div class="panel-header">
            <h2>Agendamento #{{ $agendamento->id }} <x-badge-status :status="$agendamento->status" /></h2>
            <div style="display: flex; gap: 0.6rem; flex-wrap: wrap;">
                @unless($agendamento->estaFinalizado())
                    <a href="{{ route('agendamentos.edit', $agendamento) }}" class="btn btn-primary">Alterar status</a>
                    <form method="POST" action="{{ route('agendamentos.cancelar', $agendamento) }}" style="display: inline;"
                          onsubmit="return confirm('Cancelar esta sessão? Os produtos voltam para o estoque.');">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-secondary">Cancelar sessão</button>
                    </form>
                @endunless
                <a href="{{ route('agendamentos.index') }}" class="btn btn-secondary">Voltar</a>
            </div>
        </div>

        <div class="form-grid" style="margin-top: 1rem;">
            <p>
                <strong>Cliente:</strong>
                <a href="{{ route('clientes.show', $agendamento->cliente) }}" style="color: var(--accent-red); font-weight: 600;">
                    {{ $agendamento->cliente->nome }}
                </a>
            </p>
            <p><strong>Telefone:</strong> {{ $agendamento->cliente->telefone }}</p>
            <p><strong>Data:</strong> {{ $agendamento->inicio->format('d/m/Y') }}</p>
            <p><strong>Horário:</strong> {{ $agendamento->inicio->format('H:i') }} às {{ $agendamento->fim->format('H:i') }}</p>
        </div>

        @if($agendamento->cliente->alergias)
            <x-alert tipo="erro"><strong>Atenção, alergias:</strong> {{ $agendamento->cliente->alergias }}</x-alert>
        @endif

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Categoria</th>
                        <th>Qtd.</th>
                        <th class="direita">Preço unit.</th>
                        <th class="direita">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($agendamento->itens as $item)
                        <tr>
                            <td>{{ $item->nome }}</td>
                            <td>{{ $item->categoria->nome }}</td>
                            <td>{{ $item->pivot->quantidade }}</td>
                            <td class="direita"><x-dinheiro :valor="$item->pivot->preco_unitario" /></td>
                            <td class="direita"><x-dinheiro :valor="$item->pivot->preco_unitario * $item->pivot->quantidade" /></td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="4" class="direita"><strong>Total</strong></td>
                        <td class="direita"><strong><x-dinheiro :valor="$agendamento->valor_total" /></strong></td>
                    </tr>
                    <tr>
                        <td colspan="4" class="direita helper-text">Sinal para reservar (30%)</td>
                        <td class="direita"><x-dinheiro :valor="$agendamento->valor_sinal" /></td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if($agendamento->observacoes)
            <p style="margin-top: 1.2rem;"><strong>Observações:</strong> {{ $agendamento->observacoes }}</p>
        @endif
    </div>
@endsection