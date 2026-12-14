@extends('layouts.app')

@section('titulo', 'Novo cliente')

@section('conteudo')
    <div class="card" style="max-width: 720px;">
        <h2 style="margin-top: 0;">Novo cliente</h2>

        <form method="POST" action="{{ route('clientes.store') }}">
            @include('clientes._form')
            <button type="submit" class="btn">Cadastrar</button>
            <a href="{{ route('clientes.index') }}" class="btn btn-cinza">Voltar</a>
        </form>
    </div>
@endsection
