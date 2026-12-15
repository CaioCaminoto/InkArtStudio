@extends('layouts.app')

@section('titulo', $item->nome)

@section('conteudo')
    <div class="panel-box" style="max-width: 760px;">
        <div class="panel-header">
            <h2>{{ $item->nome }}</h2>
            <x-badge-status :status="$item->ativo ? 'ATIVO' : 'INATIVO'" />
        </div>

        <p style="margin-bottom: 1rem;">{{ $item->descricao }}</p>

        <div class="form-grid" style="margin-bottom: 1.5rem;">
            <p><strong>Tipo:</strong> {{ $item->ehServico() ? 'Serviço' : 'Produto' }}</p>
            <p><strong>Categoria:</strong> {{ $item->categoria->nome }}</p>
            <p><strong>Preço:</strong> <x-dinheiro :valor="$item->preco" /></p>
            @if($item->ehServico())
                <p><strong>Duração estimada:</strong> {{ $item->duracao_minutos }} minutos</p>
            @else
                <p><strong>Estoque:</strong> {{ $item->estoque }} unidades</p>
            @endif
        </div>

        <div style="display: flex; gap: 0.8rem; flex-wrap: wrap; align-items: center;">
            <a href="{{ route('catalogo.edit', $item) }}" class="btn btn-primary">Editar</a>
            <a href="{{ route('catalogo.index') }}" class="btn btn-secondary">Voltar</a>
            <form method="POST" action="{{ route('catalogo.destroy', $item) }}" style="display: inline;"
                  onsubmit="return confirm('Excluir este item do catálogo?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-secondary">Excluir</button>
            </form>
        </div>
    </div>
@endsection