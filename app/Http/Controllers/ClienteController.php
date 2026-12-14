<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ClienteRequest;
use App\Models\Cliente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// pilar 1: CRUD de clientes (resource controller)
final class ClienteController extends Controller
{
    public function index(Request $request): View
    {
        $clientes = Cliente::busca($request->query('busca'))
            ->withCount('agendamentos')
            ->orderBy('nome')
            ->paginate(10)
            ->withQueryString(); // mantem a busca ao trocar de pagina

        return view('clientes.index', compact('clientes'));
    }

    public function create(): View
    {
        return view('clientes.create');
    }

    public function store(ClienteRequest $request): RedirectResponse
    {
        $cliente = Cliente::create($request->validated());

        return redirect()->route('clientes.show', $cliente)
            ->with('sucesso', 'Cliente cadastrado com sucesso!');
    }

    public function show(Cliente $cliente): View
    {
        // historico do cliente com os itens de cada agendamento
        $agendamentos = $cliente->agendamentos()->with('itens')->orderByDesc('inicio')->get();

        return view('clientes.show', compact('cliente', 'agendamentos'));
    }

    public function edit(Cliente $cliente): View
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(ClienteRequest $request, Cliente $cliente): RedirectResponse
    {
        $cliente->update($request->validated());

        return redirect()->route('clientes.show', $cliente)
            ->with('sucesso', 'Dados do cliente atualizados!');
    }

    public function destroy(Cliente $cliente): RedirectResponse
    {
        // a chave estrangeira bloqueia: cliente com historico nao pode sumir
        if ($cliente->agendamentos()->exists()) {
            return back()->with('erro', 'Este cliente tem agendamentos e não pode ser excluído.');
        }
        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('sucesso', 'Cliente excluído.');
    }
}
