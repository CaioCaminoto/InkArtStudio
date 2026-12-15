@extends('layouts.app')

@section('titulo', 'Catálogo')

@section('conteudo')
    <div class="panel-box">
        <div class="panel-header">
            <h2>Catálogo de serviços e produtos</h2>
            <a href="{{ route('catalogo.create') }}" class="btn btn-primary">+ Novo item</a>
        </div>

        <form method="GET" action="{{ route('catalogo.index') }}" class="form-grid" style="margin-top: 1rem;">
            <div class="form-group">
                <label for="busca">Nome</label>
                <input type="text" id="busca" name="busca" value="{{ $filtros['busca'] ?? '' }}">
            </div>

            <div class="form-group">
                <label for="tipo">Tipo</label>
                <select id="tipo" name="tipo">
                    <option value="">Todos</option>
                    <option value="SERVICO" @selected(($filtros['tipo'] ?? '') === 'SERVICO')>Serviços</option>
                    <option value="PRODUTO" @selected(($filtros['tipo'] ?? '') === 'PRODUTO')>Produtos</option>
                </select>
            </div>

            <div class="form-group">
                <label for="categoria_id">Categoria</label>
                <select id="categoria_id" name="categoria_id">
                    <option value="">Todas</option>
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}" @selected(($filtros['categoria_id'] ?? '') == $categoria->id)>
                            {{ $categoria->nome }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">Todos</option>
                    <option value="ativo" @selected(($filtros['status'] ?? '') === 'ativo')>Ativos</option>
                    <option value="inativo" @selected(($filtros['status'] ?? '') === 'inativo')>Inativos</option>
                </select>
            </div>

            <div class="form-group">
                <label for="ordem">Preço</label>
                <select id="ordem" name="ordem">
                    <option value="asc" @selected(($filtros['ordem'] ?? 'asc') === 'asc')>Menor → maior</option>
                    <option value="desc" @selected(($filtros['ordem'] ?? '') === 'desc')>Maior → menor</option>
                </select>
            </div>

            <div class="form-group" style="justify-content: flex-end; flex-direction: row; align-items: flex-end; gap: 0.6rem;">
                <button type="submit" class="btn btn-secondary">Filtrar</button>
                <a href="{{ route('catalogo.index') }}" class="btn btn-secondary">Limpar</a>
            </div>
        </form>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Tipo</th>
                        <th>Categoria</th>
                        <th>Duração / Estoque</th>
                        <th>Status</th>
                        <th class="direita">Preço</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($itens as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->nome }}</strong><br>
                                <small style="color: #6b645c;">{{ $item->descricao }}</small>
                            </td>
                            <td>{{ $item->ehServico() ? 'Serviço' : 'Produto' }}</td>
                            <td>{{ $item->categoria->nome }}</td>
                            <td>{{ $item->ehServico() ? $item->duracao_minutos . ' min' : $item->estoque . ' un.' }}</td>
                            <td><x-badge-status :status="$item->ativo ? 'ATIVO' : 'INATIVO'" /></td>
                            <td class="direita"><x-dinheiro :valor="$item->preco" /></td>
                            <td class="direita">
                                <a href="{{ route('catalogo.edit', $item) }}" class="btn btn-secondary" style="padding: 0.35rem 0.75rem; font-size: 0.68rem;">Editar</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="helper-text">Nenhum item com esses filtros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('partials._paginacao', ['pagina' => $itens])
    </div>
@endsection