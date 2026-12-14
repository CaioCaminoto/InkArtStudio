@extends('layouts.app')

@section('titulo', $cliente->nome)

@section('conteudo')
    <div class="card">
        <div class="topo">
            <h2 style="margin: 0;">{{ $cliente->nome }}</h2>
            <div>
                <a href="{{ route('agendamentos.create', ['cliente_id' => $cliente->id]) }}" class="btn">+ Agendar sessão</a>
                <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-cinza">Editar</a>
                <form method="POST" action="{{ route('clientes.destroy', $cliente) }}" style="display: inline;"
                      onsubmit="return confirm('Excluir este cliente?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-cinza">Excluir</button>
                </form>
            </div>
        </div>

        <div class="grid-2" style="margin-top: 18px;">
            <p><span class="muted">CPF:</span> {{ $cliente->cpf }}</p>
            <p><span class="muted">Nascimento:</span> {{ $cliente->data_nascimento->format('d/m/Y') }} ({{ $cliente->idade() }} anos)</p>
            <p><span class="muted">Telefone:</span> {{ $cliente->telefone }}</p>
            <p><span class="muted">E-mail:</span> {{ $cliente->email ?? '—' }}</p>
        </div>

        @if($cliente->alergias)
            <x-alert tipo="erro"><strong>Alergias:</strong> {{ $cliente->alergias }}</x-alert>
        @else
            <p class="muted">Nenhuma alergia registrada.</p>
        @endif
    </div>

    <div class="card">
        <h3 style="margin-top: 0;">Histórico de sessões</h3>
        <table>
            <thead>
                <tr><th>Data</th><th>Itens</th><th>Status</th><th class="direita">Total</th></tr>
            </thead>
            <tbody>
                @forelse($agendamentos as $agendamento)
                    <tr>
                        <td><a href="{{ route('agendamentos.show', $agendamento) }}" style="color: #fb7185;">{{ $agendamento->inicio->format('d/m/Y H:i') }}</a></td>
                        <td>{{ $agendamento->itens->pluck('nome')->join(', ') }}</td>
                        <td><x-badge-status :status="$agendamento->status" /></td>
                        <td class="direita"><x-dinheiro :valor="$agendamento->valor_total" /></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="muted">Este cliente ainda não tem sessões.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
