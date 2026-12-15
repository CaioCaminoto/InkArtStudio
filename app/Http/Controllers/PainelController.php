<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Item;
use Illuminate\View\View;

// tela inicial com os numeros do estudio e a agenda de hoje
final class PainelController extends Controller
{
    public function index(): View
    {
        $totais = $this->totais();

        // proximas sessoes (com o cliente junto: eager loading, sem N+1)
        $proximos = Agendamento::with('cliente')
            ->ativos()
            ->where('inicio', '>=', now()->startOfDay())
            ->orderBy('inicio')
            ->take(5)
            ->get();

        // id de cada categoria pelo nome, pros atalhos do catalogo (ex.: Tatuagem => 1)
        $categorias = Categoria::pluck('id', 'nome');

        return view('painel.index', compact('totais', 'proximos', 'categorias'));
    }

    // os 4 numeros dos cards do topo
    private function totais(): array
    {
        return [
            'clientes' => Cliente::count(),
            'itens_ativos' => Item::ativos()->count(),
            'pendentes' => Agendamento::where('status', Agendamento::PENDENTE)->count(),
            'confirmados' => Agendamento::where('status', Agendamento::CONFIRMADO)->count(),
        ];
    }
}
