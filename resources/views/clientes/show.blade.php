@extends('layouts.app')

@section('titulo', $cliente->nome)

@section('conteudo')
    <div class="panel-box">
        <div class="panel-header">
            <div>
                <h2>{{ $cliente->nome }}</h2>
                <span class="helper-text">Ficha cadastral do cliente (+18)</span>
            </div>

            <div style="display: flex; gap: 0.6rem; flex-wrap: wrap; align-items: center;">
                <a href="{{ route('agendamentos.create', ['cliente_id' => $cliente->id]) }}" class="btn btn-primary">+ Agendar sessão</a>
                <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-secondary">Editar</a>
                <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Voltar</a>

                <form method="POST" action="{{ route('clientes.destroy', $cliente) }}" style="display: inline;"
                      onsubmit="return confirm('Excluir este cliente?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-secondary" style="border-color: var(--accent-red); color: var(--accent-red);">
                        Excluir
                    </button>
                </form>
            </div>
        </div>

        <div class="form-grid" style="margin-top: 1rem;">
            <div class="form-group">
                <label>CPF</label>
                <p style="font-size: 0.95rem; color: var(--text-dark);">{{ $cliente->cpf }}</p>
            </div>

            <div class="form-group">
                <label>Data de nascimento</label>
                <p style="font-size: 0.95rem; color: var(--text-dark);">
                    {{ optional($cliente->data_nascimento)->format('d/m/Y') ?? '—' }} ({{ $cliente->idade() }} anos)
                </p>
            </div>

            <div class="form-group">
                <label>Telefone / WhatsApp</label>
                <p style="font-size: 0.95rem; color: var(--text-dark);">{{ $cliente->telefone }}</p>
            </div>

            <div class="form-group">
                <label>E-mail</label>
                <p style="font-size: 0.95rem; color: var(--text-dark);">{{ $cliente->email ?? '—' }}</p>
            </div>
        </div>

        <div style="margin-top: 0.5rem;">
            @if($cliente->alergias)
                <x-alert tipo="erro">
                    <strong>Atenção — Alergias registradas:</strong> {{ $cliente->alergias }}
                </x-alert>
            @else
                <p class="helper-text" style="color: #4a4641;">Nenhuma alergia registrada.</p>
            @endif
        </div>
    </div>

    <div class="panel-box">
        <div class="panel-header">
            <h2 style="font-size: 1.45rem;">Histórico de sessões</h2>
            <span class="helper-text">{{ $agendamentos->count() }} {{ $agendamentos->count() === 1 ? 'sessão registrada' : 'sessões registradas' }}</span>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Data e Horário</th>
                        <th>Itens / Procedimentos</th>
                        <th>Status</th>
                        <th style="text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($agendamentos as $agendamento)
                        <tr>
                            <td>
                                <a href="{{ route('agendamentos.show', $agendamento) }}" style="color: var(--accent-red); font-weight: 600; text-decoration: none;">
                                    {{ optional($agendamento->inicio)->format('d/m/Y H:i') ?? '—' }}
                                </a>
                            </td>
                            <td>{{ $agendamento->itens->pluck('nome')->join(', ') ?: '—' }}</td>
                            <td><x-badge-status :status="$agendamento->status" /></td>
                            <td style="text-align: right; font-weight: 600;">
                                <x-dinheiro :valor="$agendamento->valor_total" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="helper-text" style="text-align: center; padding: 1.5rem;">
                                Este cliente ainda não tem sessões registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection