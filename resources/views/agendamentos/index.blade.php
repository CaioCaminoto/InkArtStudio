@extends('layouts.app')

@section('titulo', 'Agendamentos')

@section('conteudo')
    <div class="card">
        <div class="topo">
            <h2 style="margin: 0;">Agendamentos</h2>
            <a href="{{ route('agendamentos.create') }}" class="btn">+ Novo agendamento</a>
        </div>

        <form method="GET" action="{{ route('agendamentos.index') }}" class="filtros" style="margin-top: 18px;">
            <div class="campo">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">Todos</option>
                    @foreach(\App\Models\Agendamento::STATUS as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="campo">
                <label for="data">Dia</label>
                <input type="date" id="data" name="data" value="{{ request('data') }}">
            </div>
            <button type="submit" class="btn btn-cinza">Filtrar</button>
            <a href="{{ route('agendamentos.index') }}" class="btn btn-cinza">Limpar</a>
        </form>

        <table>
            <thead>
                <tr><th>#</th><th>Data</th><th>Horário</th><th>Cliente</th><th>Itens</th><th>Status</th><th class="direita">Total</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($agendamentos as $agendamento)
                    <tr>
                        <td>{{ $agendamento->id }}</td>
                        <td>{{ $agendamento->inicio->format('d/m/Y') }}</td>
                        <td>{{ $agendamento->inicio->format('H:i') }} – {{ $agendamento->fim->format('H:i') }}</td>
                        <td>{{ $agendamento->cliente->nome }}</td>
                        <td>{{ $agendamento->itens_count }}</td>
                        <td><x-badge-status :status="$agendamento->status" /></td>
                        <td class="direita"><x-dinheiro :valor="$agendamento->valor_total" /></td>
                        <td class="direita"><a href="{{ route('agendamentos.show', $agendamento) }}" class="btn btn-cinza btn-pequeno">Abrir</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="muted">Nenhum agendamento encontrado.</td></tr>
                @endforelse
            </tbody>
        </table>

        @include('partials._paginacao', ['pagina' => $agendamentos])
    </div>
@endsection
