@extends('layouts.app')

@section('titulo', 'Editar cliente')

@section('conteudo')
    <div class="panel-box" style="max-width: 760px;">
        <div class="panel-header">
            <h2>Editar {{ $cliente->nome }}</h2>
            <span class="helper-text">* Atendimento permitido apenas para maiores de 18 anos</span>
        </div>

        <form method="POST" action="{{ route('clientes.update', $cliente) }}">
            @method('PUT')
            @include('clientes._form')

            <div style="display: flex; gap: 0.8rem; flex-wrap: wrap;">
                <button type="submit" class="btn btn-primary">Salvar alterações</button>
                <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
@endsection