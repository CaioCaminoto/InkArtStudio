@extends('layouts.app')

@section('titulo', 'Alterar agendamento')

@section('conteudo')
    <div class="panel-box" style="max-width: 600px;">
        <div class="panel-header">
            <h2>Agendamento #{{ $agendamento->id }}</h2>
            <span class="helper-text">{{ $agendamento->cliente->nome }} — {{ $agendamento->inicio->format('d/m/Y H:i') }}</span>
        </div>

        <form method="POST" action="{{ route('agendamentos.update', $agendamento) }}">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group full-width">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        @foreach(\App\Models\Agendamento::STATUS as $status)
                            <option value="{{ $status }}" @selected(old('status', $agendamento->status) === $status)>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                    @error('status') <span class="helper-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-group full-width">
                    <label for="observacoes">Observações</label>
                    <textarea id="observacoes" name="observacoes" rows="3">{{ old('observacoes', $agendamento->observacoes) }}</textarea>
                    @error('observacoes') <span class="helper-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <div style="display: flex; gap: 0.8rem; flex-wrap: wrap;">
                <button type="submit" class="btn btn-primary">Salvar</button>
                <a href="{{ route('agendamentos.show', $agendamento) }}" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
@endsection