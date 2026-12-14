@extends('layouts.app')

@section('titulo', 'Agendamento #' . $agendamento->id)

@section('conteudo')
    <div class="card">
        <div class="topo">
            <h2 style="margin: 0;">Agendamento #{{ $agendamento->id }} <x-badge-status :status="$agendamento->status" /></h2>
            <div>
                @unless($agendamento->estaFinalizado())
                    <a href="{{ route('agendamentos.edit', $agendamento) }}" class="btn">Alterar status</a>
                    <form method="POST" action="{{ route('agendamentos.cancelar', $agendamento) }}" style="display: inline;"
                          onsubmit="return confirm('Cancelar esta sessão? Os produtos voltam para o estoque.');">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-cinza">Cancelar sessão</button>
                    </form>
                @endunless
                <a href="{{ route('agendamentos.index') }}" class="btn btn-cinza">Voltar</a>
            </div>
        </div>

        <div class="grid-2" style="margin-top: 18px;">
            <p><span class="muted">Cliente:</span> <a href="{{ route('clientes.show', $agendamento->cliente) }}" style="color: #fb7185;">{{ $agendamento->cliente->nome }}</a></p>
            <p><span class="muted">Telefone:</span> {{ $agendamento->cliente->telefone }}</p>
            <p><span class="muted">Data:</span> {{ $agendamento->inicio->format('d/m/Y') }}</p>
            <p><span class="muted">Horário:</span> {{ $agendamento->inicio->format('H:i') }} às {{ $agendamento->fim->format('H:i') }}</p>
        </div>

        @if($agendamento->cliente->alergias)
            <x-alert tipo="erro"><strong>Atenção, alergias:</strong> {{ $agendamento->cliente->alergias }}</x-alert>
        @endif

        <table>
            <thead>
                <tr><th>Item</th><th>Categoria</th><th>Qtd.</th><th class="direita">Preço unit.</th><th class="direita">Subtotal</th></tr>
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
                    <td colspan="4" class="direita muted">Sinal para reservar (30%)</td>
                    <td class="direita"><x-dinheiro :valor="$agendamento->valor_sinal" /></td>
                </tr>
            </tbody>
        </table>

        @if($agendamento->observacoes)
            <p><span class="muted">Observações:</span> {{ $agendamento->observacoes }}</p>
        @endif
    </div>
@endsection
