<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Agendamento;
use Illuminate\Foundation\Http\FormRequest;

// edicao do agendamento: muda o status e as observacoes
final class UpdateAgendamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:' . implode(',', Agendamento::STATUS)],
            'observacoes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Escolha o status do agendamento.',
            'status.in' => 'Status inválido: use PENDENTE, CONFIRMADO, CONCLUIDO ou CANCELADO.',
            'observacoes.max' => 'As observações aceitam no máximo :max caracteres.',
        ];
    }
}
