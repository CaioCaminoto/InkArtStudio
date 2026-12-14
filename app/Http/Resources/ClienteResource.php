<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// traduz o Model Cliente para o JSON da API
final class ClienteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'cpf' => $this->cpf,
            'data_nascimento' => $this->data_nascimento->format('Y-m-d'),
            'idade' => $this->idade(),
            'telefone' => $this->telefone,
            'email' => $this->email,
            'alergias' => $this->alergias,
            'total_agendamentos' => $this->whenCounted('agendamentos'),
            'agendamentos' => AgendamentoResource::collection($this->whenLoaded('agendamentos')),
        ];
    }
}
