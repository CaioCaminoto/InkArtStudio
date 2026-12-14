@extends('layouts.app')

@section('titulo', 'Entrar')

@section('conteudo')
    <div class="card" style="max-width: 380px; margin: 40px auto;">
        <h2 style="margin-top: 0;">Acesso da recepção</h2>
        <p class="muted">Entre para gerenciar clientes, catálogo e agenda.</p>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <x-campo nome="email" label="E-mail" tipo="email" autofocus />
            <div class="campo">
                <label for="password">Senha</label>
                <input type="password" id="password" name="password">
                @error('password') <span class="erro-campo">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="btn" style="width: 100%;">Entrar</button>
        </form>
    </div>
@endsection
