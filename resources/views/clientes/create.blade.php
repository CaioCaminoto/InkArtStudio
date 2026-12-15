@extends('layouts.app')

@section('titulo', 'Novo cliente')

@section('conteudo')
    <div class="panel-box" style="max-width: 760px; margin: 0 auto 2rem; width: 100%; box-sizing: border-box;">
        <div class="panel-header">
            <h2>Novo cliente</h2>
            <span class="helper-text">* Atendimento permitido apenas para maiores de 18 anos</span>
        </div>

        <form method="POST" action="{{ route('clientes.store') }}" class="inkart-formulario">
            @include('clientes._form')

            <div class="form-actions inkart-acoes-form" style="display: flex; gap: 0.8rem; flex-wrap: wrap; margin-top: 1.25rem;">
                <button type="submit" class="btn btn-primary inkart-botao-primario">Cadastrar</button>
                <a href="{{ route('clientes.index') }}" class="btn btn-secondary inkart-botao-secundario">Voltar</a>
            </div>
        </form>
    </div>
@endsection