@extends('layouts.app')

@section('titulo', 'Clientes')

@section('conteudo')
    <div class="panel-box">
        <div class="panel-header">
            <h2>Clientes</h2>
            <a href="{{ route('clientes.create') }}" class="btn btn-primary">+ Novo cliente</a>
        </div>

        {{-- busca por nome ou CPF (GET, para a busca ficar na URL) --}}
        <form method="GET" action="{{ route('clientes.index') }}" class="form-grid" style="margin-top: 1rem;">
            <div class="form-group full-width" style="grid-column: 1 / -1;">
                <label for="busca">Buscar por nome ou CPF</label>
                <div style="display: flex; gap: 0.6rem; flex-wrap: wrap; align-items: center;">
                    <input type="text" id="busca" name="busca" value="{{ request('busca') }}" placeholder="Ex.: Marina ou 529.982" style="flex: 1; min-width: 220px;">
                    <button type="submit" class="btn btn-secondary">Buscar</button>
                    @if(request('busca'))
                        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Limpar</a>
                    @endif
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>Idade</th>
                        <th>Telefone</th>
                        <th>Alergias</th>
                        <th>Sessões</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clientes as $cliente)
                        <tr>
                            <td><strong>{{ $cliente->nome }}</strong></td>
                            <td>{{ $cliente->cpf }}</td>
                            <td>{{ $cliente->idade() }} anos</td>
                            <td>{{ $cliente->telefone }}</td>
                            <td>{{ $cliente->alergias ? 'Sim' : '—' }}</td>
                            <td>{{ $cliente->agendamentos_count }}</td>
                            <td class="direita">
                                <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-secondary" style="padding: 0.35rem 0.75rem; font-size: 0.68rem;">Ver</a>
                                <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-secondary" style="padding: 0.35rem 0.75rem; font-size: 0.68rem;">Editar</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="helper-text">Nenhum cliente encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('partials._paginacao', ['pagina' => $clientes])
    </div>
@endsection