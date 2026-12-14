<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ItemRequest;
use App\Models\Categoria;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// pilar 2: catalogo de servicos e produtos (rotas /catalogo)
final class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $filtros = $request->only(['tipo', 'categoria_id', 'busca', 'status', 'ordem']);

        $itens = Item::with('categoria')
            ->filtrar($filtros)
            ->when($filtros['status'] ?? null, fn ($q, $status) => $q->where('ativo', $status === 'ativo'))
            ->orderBy('preco', ($filtros['ordem'] ?? 'asc') === 'desc' ? 'desc' : 'asc')
            ->paginate(12)
            ->withQueryString();

        $categorias = Categoria::orderBy('nome')->get();

        return view('catalogo.index', compact('itens', 'categorias', 'filtros'));
    }

    public function create(): View
    {
        $categorias = Categoria::orderBy('nome')->get();

        return view('catalogo.create', compact('categorias'));
    }

    public function store(ItemRequest $request): RedirectResponse
    {
        Item::create($request->dadosLimpos());

        return redirect()->route('catalogo.index')
            ->with('sucesso', 'Item adicionado ao catálogo!');
    }

    public function show(Item $item): View
    {
        $item->load('categoria');

        return view('catalogo.show', compact('item'));
    }

    public function edit(Item $item): View
    {
        $categorias = Categoria::orderBy('nome')->get();

        return view('catalogo.edit', compact('item', 'categorias'));
    }

    public function update(ItemRequest $request, Item $item): RedirectResponse
    {
        $item->update($request->dadosLimpos());

        return redirect()->route('catalogo.index')
            ->with('sucesso', 'Item atualizado!');
    }

    public function destroy(Item $item): RedirectResponse
    {
        // item que ja foi usado em agendamento so pode ser desativado
        if ($item->agendamentos()->exists()) {
            return back()->with('erro', 'Este item já aparece em agendamentos. Desative-o em vez de excluir.');
        }
        $item->delete();

        return redirect()->route('catalogo.index')
            ->with('sucesso', 'Item excluído do catálogo.');
    }
}
