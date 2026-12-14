@extends('layouts.app')

@section('titulo', 'Catálogo')

@section('conteudo')
    <div class="card">
        <div class="topo">
            <h2 style="margin: 0;">Catálogo de serviços e produtos</h2>
            <a href="{{ route('catalogo.create') }}" class="btn">+ Novo item</a>
        </div>

        <form method="GET" action="{{ route('catalogo.index') }}" class="filtros" style="margin-top: 18px;">
            <div class="campo">
                <label for="busca">Nome</label>
                <input type="text" id="busca" name="busca" value="{{ $filtros['busca'] ?? '' }}">
            </div>
            <div class="campo">
                <label for="tipo">Tipo</label>
                <select id="tipo" name="tipo">
                    <option value="">Todos</option>
                    <option value="SERVICO" @selected(($filtros['tipo'] ?? '') === 'SERVICO')>Serviços</option>
                    <option value="PRODUTO" @selected(($filtros['tipo'] ?? '') === 'PRODUTO')>Produtos</option>
                </select>
            </div>
            <div class="campo">
                <label for="categoria_id">Categoria</label>
                <select id="categoria_id" name="categoria_id">
                    <option value="">Todas</option>
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}" @selected(($filtros['categoria_id'] ?? '') == $categoria->id)>{{ $categoria->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div class="campo">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">Todos</option>
                    <option value="ativo" @selected(($filtros['status'] ?? '') === 'ativo')>Ativos</option>
                    <option value="inativo" @selected(($filtros['status'] ?? '') === 'inativo')>Inativos</option>
                </select>
            </div>
            <div class="campo">
                <label for="ordem">Preço</label>
                <select id="ordem" name="ordem">
                    <option value="asc" @selected(($filtros['ordem'] ?? 'asc') === 'asc')>Menor → maior</option>
                    <option value="desc" @selected(($filtros['ordem'] ?? '') === 'desc')>Maior → menor</option>
                </select>
            </div>
            <button type="submit" class="btn btn-cinza">Filtrar</button>
            <a href="{{ route('catalogo.index') }}" class="btn btn-cinza">Limpar</a>
        </form>

        <table>
            <thead>
                <tr><th>Item</th><th>Tipo</th><th>Categoria</th><th>Duração / Estoque</th><th>Status</th><th class="direita">Preço</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($itens as $item)
                    <tr>
                        <td><strong>{{ $item->nome }}</strong><br><span class="muted">{{ $item->descricao }}</span></td>
                        <td>{{ $item->ehServico() ? '✒️ Serviço' : '📦 Produto' }}</td>
                        <td>{{ $item->categoria->nome }}</td>
                        <td>{{ $item->ehServico() ? $item->duracao_minutos . ' min' : $item->estoque . ' un.' }}</td>
                        <td><x-badge-status :status="$item->ativo ? 'ATIVO' : 'INATIVO'" /></td>
                        <td class="direita"><x-dinheiro :valor="$item->preco" /></td>
                        <td class="direita"><a href="{{ route('catalogo.edit', $item) }}" class="btn btn-cinza btn-pequeno">Editar</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted">Nenhum item com esses filtros.</td></tr>
                @endforelse
            </tbody>
        </table>

        @include('partials._paginacao', ['pagina' => $itens])
    </div>
@endsection
