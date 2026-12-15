@extends('layouts.app')

@section('titulo', 'Entrar')

@section('conteudo')
    <div class="panel-box" style="max-width: 420px; margin: 40px auto;">
        <div class="panel-header">
            <h2>Acesso da recepção</h2>
            <span class="helper-text">Entre para gerenciar clientes, catálogo e agenda.</span>
        </div>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="form-grid">
                <div class="form-group full-width">
                    <x-campo nome="email" label="E-mail" tipo="email" autofocus />
                </div>

                <div class="form-group full-width">
                    <label for="password">Senha</label>
                    <input type="password" id="password" name="password">
                    @error('password') <span class="helper-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Entrar</button>
        </form>
    </div>
@endsection