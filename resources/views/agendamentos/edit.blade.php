@extends('layouts.app')

@section('titulo', 'Alterar agendamento')

@section('conteudo')
    <div class="card" style="max-width: 600px;">
        <h2 style="margin-top: 0;">Agendamento #{{ $agendamento->id }}</h2>
        <p class="muted">{{ $agendamento->cliente->nome }} — {{ $agendamento->inicio->format('d/m/Y H:i') }}</p>

        <form method="POST" action="{{ route('agendamentos.update', $agendamento) }}">
            @csrf
            @method('PUT')

            <div class="campo">
                <label for="status">Status</label>
                <select id="status" name="status">
                    @foreach(\App\Models\Agendamento::STATUS as $status)
                        <option value="{{ $status }}" @selected(old('status', $agendamento->status) === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                @error('status') <span class="erro-campo">{{ $message }}</span> @enderror
            </div>

            <div class="campo">
                <label for="observacoes">Observações</label>
                <textarea id="observacoes" name="observacoes" rows="3">{{ old('observacoes', $agendamento->observacoes) }}</textarea>
                @error('observacoes') <span class="erro-campo">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn">Salvar</button>
            <a href="{{ route('agendamentos.show', $agendamento) }}" class="btn btn-cinza">Voltar</a>
        </form>
    </div>
@endsection
