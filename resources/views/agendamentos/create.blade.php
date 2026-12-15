@extends('layouts.app')

@section('titulo', 'Novo agendamento')

@section('conteudo')
    <div class="panel-box">
        <div class="panel-header">
            <h2>Novo agendamento</h2>
            <span class="helper-text">* O horário de término, o valor total e o sinal (30%) são calculados pelo sistema.</span>
        </div>

        <form method="POST" action="{{ route('agendamentos.store') }}">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label for="cliente_id">Cliente</label>
                    <select id="cliente_id" name="cliente_id" required>
                        <option value="">Selecione...</option>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id }}" @selected(old('cliente_id', $clienteEscolhido) == $cliente->id)>
                                {{ $cliente->nome }} — {{ $cliente->cpf }}
                            </option>
                        @endforeach
                    </select>
                    @error('cliente_id') <span class="helper-text">{{ $message }}</span> @enderror
                </div>

                <x-campo nome="inicio" label="Data e horário de início" tipo="datetime-local" required />
            </div>

            <div class="panel-header" style="margin-top: 1.5rem;">
                <h3>Itens da sessão</h3>
            </div>

            @error('itens') <x-alert tipo="erro">{{ $message }}</x-alert> @enderror

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Tipo</th>
                            <th>Duração / Estoque</th>
                            <th class="direita">Preço</th>
                            <th style="width: 100px;">Qtd.</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($itens as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->nome }}</strong>
                                    <span class="helper-text">({{ $item->categoria->nome }})</span>
                                </td>
                                <td>{{ $item->ehServico() ? 'Serviço' : 'Produto' }}</td>
                                <td>{{ $item->ehServico() ? $item->duracao_minutos . ' min' : $item->estoque . ' un.' }}</td>
                                <td class="direita"><x-dinheiro :valor="$item->preco" /></td>
                                <td>
                                    <input type="number"
                                           name="itens[{{ $item->id }}]"
                                           value="{{ old('itens.' . $item->id, 0) }}"
                                           min="0"
                                           max="10"
                                           class="qtd"
                                           data-preco="{{ $item->preco }}"
                                           style="width: 75px;">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 1.2rem; margin-bottom: 1.2rem;">
                <p style="font-size: 1.05rem;">
                    Prévia do total: <strong id="previa-total">R$ 0,00</strong>
                </p>
            </div>

            <div class="form-grid">
                <div class="form-group full-width">
                    <label for="observacoes">Observações (desenho, local do corpo...)</label>
                    <textarea id="observacoes" name="observacoes" rows="2">{{ old('observacoes') }}</textarea>
                    @error('observacoes') <span class="helper-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <div style="display: flex; gap: 0.8rem; flex-wrap: wrap;">
                <button type="submit" class="btn btn-primary">Agendar</button>
                <a href="{{ route('agendamentos.index') }}" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        // só uma prévia na tela; o valor que vale é calculado no back-end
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