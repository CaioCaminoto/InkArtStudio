@extends('layouts.app')

@section('titulo', 'Clientes')

@section('conteudo')
    <div class="card">
        <div class="topo">
            <h2 style="margin: 0;">Clientes</h2>
            <a href="{{ route('clientes.create') }}" class="btn">+ Novo cliente</a>
        </div>

        {{-- busca por nome ou CPF (GET, para a busca ficar na URL) --}}
        <form method="GET" action="{{ route('clientes.index') }}" class="filtros" style="margin-top: 18px;">
            <div class="campo" style="flex: 1;">
                <label for="busca">Buscar por nome ou CPF</label>
                <input type="text" id="busca" name="busca" value="{{ request('busca') }}" placeholder="Ex.: Marina ou 529.982">
            </div>
            <button type="submit" class="btn btn-cinza">Buscar</button>
            @if(request('busca'))
                <a href="{{ route('clientes.index') }}" class="btn btn-cinza">Limpar</a>
            @endif
        </form>

        <table>
            <thead>
                <tr><th>Nome</th><th>CPF</th><th>Idade</th><th>Telefone</th><th>Alergias</th><th>Sessões</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($clientes as $cliente)
                    <tr>
                        <td><strong>{{ $cliente->nome }}</strong></td>
                        <td>{{ $cliente->cpf }}</td>
                        <td>{{ $cliente->idade() }} anos</td>
                        <td>{{ $cliente->telefone }}</td>
                        <td>{{ $cliente->alergias ? '⚠️ Sim' : '—' }}</td>
                        <td>{{ $cliente->agendamentos_count }}</td>
                        <td class="direita">
                            <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-cinza btn-pequeno">Ver</a>
                            <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-cinza btn-pequeno">Editar</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted">Nenhum cliente encontrado.</td></tr>
                @endforelse
            </tbody>
        </table>

        @include('partials._paginacao', ['pagina' => $clientes])
    </div>
@endsection
