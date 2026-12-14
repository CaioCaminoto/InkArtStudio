@extends('layouts.app')

@section('titulo', 'Novo agendamento')

@section('conteudo')
    <div class="card">
        <h2 style="margin-top: 0;">Novo agendamento</h2>
        <p class="muted">O horário de término, o valor total e o sinal (30%) são calculados pelo sistema.</p>

        <form method="POST" action="{{ route('agendamentos.store') }}">
            @csrf

            <div class="grid-2">
                <div class="campo">
                    <label for="cliente_id">Cliente</label>
                    <select id="cliente_id" name="cliente_id" required>
                        <option value="">Selecione...</option>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id }}" @selected(old('cliente_id', $clienteEscolhido) == $cliente->id)>{{ $cliente->nome }} — {{ $cliente->cpf }}</option>
                        @endforeach
                    </select>
                    @error('cliente_id') <span class="erro-campo">{{ $message }}</span> @enderror
                </div>
                <x-campo nome="inicio" label="Data e horário de início" tipo="datetime-local" required />
            </div>

            <h3>Itens da sessão</h3>
            @error('itens') <x-alert tipo="erro">{{ $message }}</x-alert> @enderror

            <table>
                <thead>
                    <tr><th>Item</th><th>Tipo</th><th>Duração / Estoque</th><th class="direita">Preço</th><th style="width: 90px;">Qtd.</th></tr>
                </thead>
                <tbody>
                    @foreach($itens as $item)
                        <tr>
                            <td>{{ $item->nome }} <span class="muted">({{ $item->categoria->nome }})</span></td>
                            <td>{{ $item->ehServico() ? '✒️ Serviço' : '📦 Produto' }}</td>
                            <td>{{ $item->ehServico() ? $item->duracao_minutos . ' min' : $item->estoque . ' un.' }}</td>
                            <td class="direita"><x-dinheiro :valor="$item->preco" /></td>
                            <td>
                                <input type="number" name="itens[{{ $item->id }}]" value="{{ old('itens.' . $item->id, 0) }}"
                                       min="0" max="10" class="qtd" data-preco="{{ $item->preco }}"
                                       style="width: 70px; padding: 6px; background: #0d0d0f; color: #f4f4f5; border: 1px solid #3f3f46; border-radius: 4px;">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <p style="font-size: 1.1rem;">Prévia do total: <strong id="previa-total">R$ 0,00</strong></p>

            <div class="campo">
                <label for="observacoes">Observações (desenho, local do corpo...)</label>
                <textarea id="observacoes" name="observacoes" rows="2">{{ old('observacoes') }}</textarea>
                @error('observacoes') <span class="erro-campo">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn">Agendar</button>
            <a href="{{ route('agendamentos.index') }}" class="btn btn-cinza">Voltar</a>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        // so uma previa na tela; o valor que vale e calculado no back-end
        const campos = document.querySelectorAll('.qtd');
        const atualizarPrevia = () => {
            let total = 0;
            campos.forEach(c => total += Number(c.dataset.preco) * Number(c.value || 0));
            document.getElementById('previa-total').textContent =
                total.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
        };
        campos.forEach(c => c.addEventListener('input', atualizarPrevia));
        atualizarPrevia();
    </script>
@endpush
