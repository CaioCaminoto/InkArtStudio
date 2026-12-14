<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// valida o formulario de novo agendamento (as regras de agenda ficam no AgendamentoService)
final class StoreAgendamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cliente_id' => ['required', 'integer', 'exists:clientes,id'],
            // bloqueia data retroativa: o horario precisa ser no futuro
            'inicio' => ['required', 'date', 'after:now'],
            // itens[id_do_item] = quantidade
            'itens' => ['required', 'array'],
            'itens.*' => ['nullable', 'integer', 'min:0', 'max:10'],
            'observacoes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'cliente_id.required' => 'Selecione o cliente.',
            'cliente_id.exists' => 'Cliente não encontrado.',
            'inicio.required' => 'Informe a data e o horário da sessão.',
            'inicio.date' => 'Data/horário inválido.',
            'inicio.after' => 'Não é possível agendar em data ou horário que já passou.',
            'itens.required' => 'Escolha pelo menos uma sessão (serviço).',
            'itens.*.integer' => 'A quantidade precisa ser um número inteiro.',
            'itens.*.min' => 'A quantidade não pode ser negativa.',
            'itens.*.max' => 'No máximo :max unidades por item.',
        ];
    }
}
