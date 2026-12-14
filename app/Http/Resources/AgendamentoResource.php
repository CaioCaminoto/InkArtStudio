<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class AgendamentoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'inicio' => $this->inicio->format('Y-m-d H:i'),
            'fim' => $this->fim->format('Y-m-d H:i'),
            'valor_total' => (float) $this->valor_total,
            'valor_sinal' => (float) $this->valor_sinal,
            'observacoes' => $this->observacoes,
            'cliente' => $this->whenLoaded('cliente', fn () => [
                'id' => $this->cliente->id,
                'nome' => $this->cliente->nome,
                'telefone' => $this->cliente->telefone,
            ]),
            'itens' => ItemResource::collection($this->whenLoaded('itens')),
            'criado_em' => $this->created_at?->toIso8601String(),
        ];
    }
}
