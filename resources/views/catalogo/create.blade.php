@extends('layouts.app')

@section('titulo', 'Novo item')

@section('conteudo')
    <div class="card" style="max-width: 720px;">
        <h2 style="margin-top: 0;">Novo item do catálogo</h2>

        <form method="POST" action="{{ route('catalogo.store') }}">
            @include('catalogo._form')
            <button type="submit" class="btn">Cadastrar</button>
            <a href="{{ route('catalogo.index') }}" class="btn btn-cinza">Voltar</a>
        </form>
    </div>
@endsection
