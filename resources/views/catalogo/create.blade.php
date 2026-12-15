@extends('layouts.app')

@section('titulo', 'Novo item')

@section('conteudo')

<div class="panel-box" style="max-width:760px;margin-left:auto;margin-right:auto;">

    <div class="panel-box" style="max-width: 760px;">
        <div class="panel-header">
            <h2>Novo item do catálogo</h2>
        </div>

        <form method="POST" action="{{ route('catalogo.store') }}">
            @include('catalogo._form')

            <div style="display: flex; gap: 0.8rem; flex-wrap: wrap;">
                <button type="submit" class="btn btn-primary">Cadastrar</button>
                <a href="{{ route('catalogo.index') }}" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
@endsection