@extends('layouts.app')

@section('titulo', 'Editar cliente')

@section('conteudo')
    <div class="card" style="max-width: 720px;">
        <h2 style="margin-top: 0;">Editar {{ $cliente->nome }}</h2>

        <form method="POST" action="{{ route('clientes.update', $cliente) }}">
            @method('PUT')
            @include('clientes._form')
            <button type="submit" class="btn">Salvar alterações</button>
            <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-cinza">Voltar</a>
        </form>
    </div>
@endsection
