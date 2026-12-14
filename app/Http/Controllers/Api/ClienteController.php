<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClienteRequest;
use App\Http\Resources\ClienteResource;
use App\Models\Cliente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

final class ClienteController extends Controller
{
    // GET /api/clientes?busca= -> 200 paginado
    public function index(Request $request): AnonymousResourceCollection
    {
        $clientes = Cliente::busca($request->query('busca'))
            ->withCount('agendamentos')
            ->orderBy('nome')
            ->paginate(10);

        return ClienteResource::collection($clientes);
    }

    // POST /api/clientes -> 201 (o mesmo Form Request da tela, com a regra dos 18 anos)
    public function store(ClienteRequest $request): JsonResponse
    {
        $cliente = Cliente::create($request->validated());

        return ClienteResource::make($cliente)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    // GET /api/clientes/{id} -> 200 com o historico (ou 404)
    public function show(Cliente $cliente): ClienteResource
    {
        $cliente->load('agendamentos.itens');

        return ClienteResource::make($cliente);
    }
}
