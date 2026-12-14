<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\AgendamentoException;
use App\Models\Agendamento;
use App\Models\Item;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

// regras de negocio do agendamento, usadas pela tela (web) e pela API
final class AgendamentoService {
    private const PERCENTUAL_SINAL = 0.30; // sinal de 30% para reservar o horario

    // cria o agendamento: valida as regras, calcula fim/total e baixa o estoque
    public function criar(array $dados): Agendamento {
        return DB::transaction(function () use ($dados) {
            $itens = $this->buscarItens($dados['itens']);
            $inicio = Carbon::parse($dados['inicio']);
            $fim = $inicio->copy()->addMinutes($this->duracaoTotal($itens));

            $this->validarConflito($inicio, $fim);
            $total = $this->valorTotal($itens);

            $agendamento = Agendamento::create([
                'cliente_id' => $dados['cliente_id'],
                'inicio' => $inicio,
                'fim' => $fim,
                'status' => Agendamento::PENDENTE,
                'valor_total' => $total,
                'valor_sinal' => round($total * self::PERCENTUAL_SINAL, 2),
                'observacoes' => $dados['observacoes'] ?? null,
            ]);
            $this->vincularItens($agendamento, $itens);

            return $agendamento;
        });
    }

    // muda o status (e as observacoes); cancelar devolve os produtos pro estoque
    public function atualizar(Agendamento $agendamento, string $status, ?string $observacoes = null): Agendamento {
        if ($agendamento->estaFinalizado() && $status !== $agendamento->status) {
            throw new AgendamentoException('Agendamento concluído ou cancelado não pode mudar de status.', 'status');
        }

        return DB::transaction(function () use ($agendamento, $status, $observacoes) {
            if ($status === Agendamento::CANCELADO && $agendamento->status !== Agendamento::CANCELADO) {
                $this->devolverEstoque($agendamento);
            }
            $agendamento->update(['status' => $status, 'observacoes' => $observacoes]);

            return $agendamento;
        });
    }

    // carrega os itens escolhidos e junta a quantidade em cada um
    private function buscarItens(array $quantidades): Collection {
        $quantidades = array_filter($quantidades, fn ($qtd) => (int) $qtd > 0);
        $itens = Item::ativos()->whereIn('id', array_keys($quantidades))->get();

        if ($itens->count() !== count($quantidades)) {
            throw new AgendamentoException('Algum item escolhido não existe ou está inativo no catálogo.', 'itens');
        }

        foreach ($itens as $item) {
            $item->quantidade = (int) $quantidades[$item->id];
            $this->validarEstoque($item);
        }

        if ($itens->doesntContain(fn (Item $item) => $item->ehServico())) {
            throw new AgendamentoException('Escolha pelo menos uma sessão (serviço) para agendar.', 'itens');
        }

        return $itens;
    }

    private function validarEstoque(Item $item): void {
        if (! $item->ehServico() && $item->quantidade > $item->estoque) {
            throw new AgendamentoException("Estoque insuficiente de {$item->nome} (disponível: {$item->estoque}).", 'itens');
        }
    }

    // a sessao dura a soma das duracoes dos servicos escolhidos
    private function duracaoTotal(Collection $itens): int {
        return $itens->filter(fn (Item $item) => $item->ehServico())
            ->sum(fn (Item $item) => $item->duracao_minutos * $item->quantidade);
    }

    private function valorTotal(Collection $itens): float {
        return round($itens->sum(fn (Item $item) => (float) $item->preco * $item->quantidade), 2);
    }

    // o estudio tem uma agenda so: nao pode ter dois agendamentos no mesmo horario
    private function validarConflito(Carbon $inicio, Carbon $fim): void {
        $conflito = Agendamento::ativos()->noIntervalo($inicio, $fim)->with('cliente')->first();

        if ($conflito) {
            $horario = $conflito->inicio->format('d/m H:i') . ' às ' . $conflito->fim->format('H:i');
            throw new AgendamentoException("Horário ocupado: já existe uma sessão de {$horario}.");
        }
    }

    // grava os itens na tabela pivo com o preco do dia e baixa o estoque dos produtos
    private function vincularItens(Agendamento $agendamento, Collection $itens): void {
        foreach ($itens as $item) {
            $agendamento->itens()->attach($item->id, [
                'quantidade' => $item->quantidade,
                'preco_unitario' => $item->preco,
            ]);

            if (! $item->ehServico()) {
                $item->decrement('estoque', $item->quantidade);
            }
        }
    }

    private function devolverEstoque(Agendamento $agendamento): void {
        foreach ($agendamento->itens as $item) {
            if (! $item->ehServico()) {
                $item->increment('estoque', $item->pivot->quantidade);
            }
        }
    }
}
