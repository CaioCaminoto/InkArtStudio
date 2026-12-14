<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\AgendamentoException;
use App\Http\Requests\StoreAgendamentoRequest;
use App\Http\Requests\UpdateAgendamentoRequest;
use App\Models\Agendamento;
use App\Models\Cliente;
use App\Models\Item;
use App\Services\AgendamentoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// pilar 3: agendamentos. A regra de negocio fica no AgendamentoService (injecao de dependencia)
final class AgendamentoController extends Controller
{
    public function __construct(private AgendamentoService $service)
    {
    }

    public function index(Request $request): View
    {
        $agendamentos = Agendamento::with('cliente')
            ->withCount('itens')
            ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
            ->when($request->query('data'), fn ($q, $data) => $q->whereDate('inicio', $data))
            ->orderByDesc('inicio')
            ->paginate(10)
            ->withQueryString();

        return view('agendamentos.index', compact('agendamentos'));
    }

    public function create(Request $request): View
    {
        $clientes = Cliente::orderBy('nome')->get(['id', 'nome', 'cpf']);
        $itens = Item::with('categoria')->ativos()->orderBy('tipo', 'desc')->orderBy('nome')->get();
        $clienteEscolhido = $request->query('cliente_id');

        return view('agendamentos.create', compact('clientes', 'itens', 'clienteEscolhido'));
    }

    public function store(StoreAgendamentoRequest $request): RedirectResponse
    {
        try {
            $agendamento = $this->service->criar($request->validated());
        } catch (AgendamentoException $e) {
            // regra quebrada (conflito, sem servico, sem estoque): volta com a mensagem
            return back()->withErrors([$e->campo() => $e->getMessage()])->withInput();
        }

        return redirect()->route('agendamentos.show', $agendamento)
            ->with('sucesso', 'Sessão agendada! Valor total e sinal calculados.');
    }

    public function show(Agendamento $agendamento): View
    {
        $agendamento->load(['cliente', 'itens.categoria']);

        return view('agendamentos.show', compact('agendamento'));
    }

    public function edit(Agendamento $agendamento): View
    {
        $agendamento->load('cliente');

        return view('agendamentos.edit', compact('agendamento'));
    }

    public function update(UpdateAgendamentoRequest $request, Agendamento $agendamento): RedirectResponse
    {
        try {
            $this->service->atualizar($agendamento, $request->validated('status'), $request->validated('observacoes'));
        } catch (AgendamentoException $e) {
            return back()->withErrors([$e->campo() => $e->getMessage()])->withInput();
        }

        return redirect()->route('agendamentos.show', $agendamento)
            ->with('sucesso', 'Agendamento atualizado!');
    }

    // cancelar = mudar o status para CANCELADO (o historico continua guardado)
    public function cancelar(Agendamento $agendamento): RedirectResponse
    {
        try {
            $this->service->atualizar($agendamento, Agendamento::CANCELADO, $agendamento->observacoes);
        } catch (AgendamentoException $e) {
            return back()->with('erro', $e->getMessage());
        }

        return redirect()->route('agendamentos.show', $agendamento)
            ->with('sucesso', 'Agendamento cancelado e produtos devolvidos ao estoque.');
    }
}
