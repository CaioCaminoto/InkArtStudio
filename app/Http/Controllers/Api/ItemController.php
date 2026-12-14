<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ItemResource;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

// catalogo na API: so leitura dos itens ativos
final class ItemController extends Controller
{
    // GET /api/itens?tipo=SERVICO&categoria_id=1&ordem=desc -> 200
    public function index(Request $request): AnonymousResourceCollection
    {
        $itens = Item::with('categoria')
            ->ativos()
            ->filtrar($request->only(['tipo', 'categoria_id', 'busca']))
            ->orderBy('preco', $request->query('ordem') === 'desc' ? 'desc' : 'asc')
            ->paginate(20);

        return ItemResource::collection($itens);
    }

    // GET /api/itens/{id} -> 200 (ou 404)
    public function show(Item $item): ItemResource
    {
        return ItemResource::make($item->load('categoria'));
    }
}
