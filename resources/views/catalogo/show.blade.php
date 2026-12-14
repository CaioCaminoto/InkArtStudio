@extends('layouts.app')

@section('titulo', $item->nome)

@section('conteudo')
    <div class="card" style="max-width: 720px;">
        <div class="topo">
            <h2 style="margin: 0;">{{ $item->nome }}</h2>
            <x-badge-status :status="$item->ativo ? 'ATIVO' : 'INATIVO'" />
        </div>

        <p>{{ $item->descricao }}</p>
        <p><span class="muted">Tipo:</span> {{ $item->ehServico() ? 'Serviço' : 'Produto' }}</p>
        <p><span class="muted">Categoria:</span> {{ $item->categoria->nome }}</p>
        <p><span class="muted">Preço:</span> <x-dinheiro :valor="$item->preco" /></p>
        @if($item->ehServico())
            <p><span class="muted">Duração estimada:</span> {{ $item->duracao_minutos }} minutos</p>
        @else
            <p><span class="muted">Estoque:</span> {{ $item->estoque }} unidades</p>
        @endif

        <a href="{{ route('catalogo.edit', $item) }}" class="btn">Editar</a>
        <a href="{{ route('catalogo.index') }}" class="btn btn-cinza">Voltar</a>
        <form method="POST" action="{{ route('catalogo.destroy', $item) }}" style="display: inline;"
              onsubmit="return confirm('Excluir este item do catálogo?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-cinza">Excluir</button>
        </form>
    </div>
@endsection
