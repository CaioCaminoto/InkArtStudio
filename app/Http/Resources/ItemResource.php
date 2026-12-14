<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class ItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'tipo' => $this->tipo,
            'categoria' => $this->whenLoaded('categoria', fn () => $this->categoria->nome),
            'preco' => (float) $this->preco,
            'ativo' => $this->ativo,
            'duracao_minutos' => $this->duracao_minutos,
            'estoque' => $this->estoque,
            // so aparece quando o item vem dentro de um agendamento (tabela pivo)
            'quantidade' => $this->whenPivotLoaded('agendamento_item', fn () => $this->pivot->quantidade),
            'preco_unitario' => $this->whenPivotLoaded('agendamento_item', fn () => (float) $this->pivot->preco_unitario),
        ];
    }
}
