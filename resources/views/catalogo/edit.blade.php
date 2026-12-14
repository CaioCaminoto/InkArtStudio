@extends('layouts.app')

@section('titulo', 'Editar item')

@section('conteudo')
    <div class="card" style="max-width: 720px;">
        <h2 style="margin-top: 0;">Editar {{ $item->nome }}</h2>

        <form method="POST" action="{{ route('catalogo.update', $item) }}">
            @method('PUT')
            @include('catalogo._form')
            <button type="submit" class="btn">Salvar alterações</button>
            <a href="{{ route('catalogo.show', $item) }}" class="btn btn-cinza">Voltar</a>
        </form>
    </div>
@endsection
