<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Agendamento;
use App\Models\Cliente;
use App\Models\Item;
use App\Services\AgendamentoService;
use Illuminate\Database\Seeder;

// usa o proprio AgendamentoService, assim o total, o fim e o estoque saem certinhos
final class AgendamentoSeeder extends Seeder
{
    public function run(AgendamentoService $service): void
    {
        $clientes = Cliente::orderBy('id')->take(12)->get();
        $item = fn (string $nome) => Item::where('nome', $nome)->value('id');

        // [dias a partir de hoje, hora, itens => quantidade, status final]
        $agenda = [
            [-6, '10:00', [$item('Sessão de Tatuagem M') => 1, $item('Pomada Cicatrizante 25g') => 1], Agendamento::CONCLUIDO],
            [-3, '14:00', [$item('Aplicação de Piercing - Orelha') => 2, $item('Joia Titânio - Argola 8mm') => 2], Agendamento::CONCLUIDO],
            [-1, '16:00', [$item('Sessão de Tatuagem P') => 1], Agendamento::CANCELADO],
            [1, '10:00', [$item('Sessão de Tatuagem G') => 1, $item('Película Protetora (rolo)') => 1], Agendamento::CONFIRMADO],
            [1, '15:00', [$item('Aplicação de Piercing - Nariz') => 1, $item('Joia Titânio - Labret Cristal') => 1], Agendamento::PENDENTE],
            [2, '09:00', [$item('Sessão de Tatuagem P') => 1, $item('Retoque de Tatuagem') => 1], Agendamento::CONFIRMADO],
            [2, '13:00', [$item('Sessão de Tatuagem M') => 1], Agendamento::PENDENTE],
            [3, '11:00', [$item('Aplicação de Piercing - Umbigo') => 1, $item('Joia Titânio - Barbell Umbigo') => 1, $item('Spray Salino para Piercing') => 1], Agendamento::PENDENTE],
            [4, '14:00', [$item('Sessão de Tatuagem G') => 1], Agendamento::PENDENTE],
            [5, '10:00', [$item('Sessão de Tatuagem M') => 1, $item('Sabonete Neutro Antisséptico') => 1], Agendamento::CONFIRMADO],
        ];

        foreach ($agenda as $i => [$dias, $hora, $itens, $status]) {
            $agendamento = $service->criar([
                'cliente_id' => $clientes[$i]->id,
                'inicio' => now()->addDays($dias)->format('Y-m-d') . " {$hora}",
                'itens' => $itens,
            ]);

            if ($status !== Agendamento::PENDENTE) {
                $service->atualizar($agendamento, $status, 'Gerado pelo seeder.');
            }
        }
    }
}
