@extends('layouts.app')

@section('titulo', 'Agendamentos')

@section('conteudo')
    <div class="panel-box">
        <div class="panel-header">
            <h2>Agendamentos</h2>
            <a href="{{ route('agendamentos.create') }}" class="btn btn-primary">+ Novo agendamento</a>
        </div>

        <form method="GET" action="{{ route('agendamentos.index') }}" class="form-grid" style="margin-top: 1rem;">
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">Todos</option>
                    @foreach(\App\Models\Agendamento::STATUS as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="data">Dia</label>
                <input type="date" id="data" name="data" value="{{ request('data') }}">
            </div>

            <div class="form-group" style="justify-content: flex-end; flex-direction: row; align-items: flex-end; gap: 0.6rem;">
                <button type="submit" class="btn btn-secondary">Filtrar</button>
                <a href="{{ route('agendamentos.index') }}" class="btn btn-secondary">Limpar</a>
            </div>
        </form>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Data</th>
                        <th>Horário</th>
                        <th>Cliente</th>
                        <th>Itens</th>
                        <th>Status</th>
                        <th class="direita">Total</th>
                        <th></th>
                    </tr>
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
                            <td class="direita">
                                <a href="{{ route('agendamentos.show', $agendamento) }}" class="btn btn-secondary" style="padding: 0.35rem 0.75rem; font-size: 0.68rem;">Abrir</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="helper-text">Nenhum agendamento encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('partials._paginacao', ['pagina' => $agendamentos])
    </div>
@endsection