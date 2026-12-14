<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Exceptions\AgendamentoException;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAgendamentoRequest;
use App\Http\Requests\UpdateAgendamentoRequest;
use App\Http\Resources\AgendamentoResource;
use App\Models\Agendamento;
use App\Services\AgendamentoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

// mesma regra da tela: quem decide e o AgendamentoService
final class AgendamentoController extends Controller
{
    public function __construct(private AgendamentoService $service)
    {
    }

    // GET /api/agendamentos?status=PENDENTE&data=2026-12-20 -> 200
    public function index(Request $request): AnonymousResourceCollection
    {
        $agendamentos = Agendamento::with(['cliente', 'itens'])
            ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
            ->when($request->query('data'), fn ($q, $data) => $q->whereDate('inicio', $data))
            ->orderByDesc('inicio')
            ->paginate(10);

        return AgendamentoResource::collection($agendamentos);
    }

    // POST /api/agendamentos -> 201 (422 se quebrar regra: conflito, sem servico, estoque)
    public function store(StoreAgendamentoRequest $request): JsonResponse
    {
        try {
            $agendamento = $this->service->criar($request->validated());
        } catch (AgendamentoException $e) {
            return $this->erro($e, Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return AgendamentoResource::make($agendamento->load(['cliente', 'itens']))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    // GET /api/agendamentos/{id} -> 200 (ou 404)
    public function show(Agendamento $agendamento): AgendamentoResource
    {
        return AgendamentoResource::make($agendamento->load(['cliente', 'itens']));
    }

    // PATCH /api/agendamentos/{id}/status -> 200 (400 se o agendamento ja foi finalizado)
    public function atualizarStatus(UpdateAgendamentoRequest $request, Agendamento $agendamento): JsonResponse
    {
        try {
            $this->service->atualizar($agendamento, $request->validated('status'), $request->validated('observacoes'));
        } catch (AgendamentoException $e) {
            return $this->erro($e, Response::HTTP_BAD_REQUEST);
        }

        return AgendamentoResource::make($agendamento->load(['cliente', 'itens']))->response();
    }

    // erro no mesmo formato que o Laravel usa na validacao (message + errors)
    private function erro(AgendamentoException $e, int $status): JsonResponse
    {
        return response()->json([
            'message' => $e->getMessage(),
            'errors' => [$e->campo() => [$e->getMessage()]],
        ], $status, [], JSON_UNESCAPED_UNICODE);
    }
}
