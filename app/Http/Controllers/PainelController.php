<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\Cliente;
use App\Models\Item;
use Illuminate\View\View;

// tela inicial com os numeros do estudio e a agenda de hoje
final class PainelController extends Controller
{
    public function index(): View
    {
        $totais = [
            'clientes' => Cliente::count(),
            'itens_ativos' => Item::ativos()->count(),
            'pendentes' => Agendamento::where('status', Agendamento::PENDENTE)->count(),
            'confirmados' => Agendamento::where('status', Agendamento::CONFIRMADO)->count(),
        ];

        // proximas sessoes (com o cliente junto: eager loading, sem N+1)
        $proximos = Agendamento::with('cliente')
            ->ativos()
            ->where('inicio', '>=', now()->startOfDay())
            ->orderBy('inicio')
            ->take(5)
            ->get();

        return view('painel.index', compact('totais', 'proximos'));
    }
}
