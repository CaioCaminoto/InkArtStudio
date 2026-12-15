@extends('layouts.app')

@section('titulo', 'Editar item')

@section('conteudo')
    <div class="panel-box" style="max-width: 760px;">
        <div class="panel-header">
            <h2>Editar {{ $item->nome }}</h2>
        </div>

        <form method="POST" action="{{ route('catalogo.update', $item) }}">
            @method('PUT')
            @include('catalogo._form')

            <div style="display: flex; gap: 0.8rem; flex-wrap: wrap;">
                <button type="submit" class="btn btn-primary">Salvar alterações</button>
                <a href="{{ route('catalogo.show', $item) }}" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
@endsection