<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\CpfRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// valida o cadastro e a edicao de cliente (o mesmo request serve para os dois)
final class ClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // deixa CPF e telefone sempre no mesmo formato antes de validar
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nome' => trim((string) $this->input('nome')),
            'cpf' => $this->formatar((string) $this->input('cpf'), '/^(\d{3})(\d{3})(\d{3})(\d{2})$/', '$1.$2.$3-$4'),
            'telefone' => $this->formatar((string) $this->input('telefone'), '/^(\d{2})(\d{4,5})(\d{4})$/', '($1) $2-$3'),
            'email' => $this->input('email') ? strtolower(trim((string) $this->input('email'))) : null,
        ]);
    }

    public function rules(): array
    {
        // na edicao ignora o proprio cliente na regra de unico
        $id = $this->route('cliente')?->id;

        return [
            'nome' => ['required', 'string', 'min:3', 'max:150'],
            'cpf' => ['required', new CpfRule(), Rule::unique('clientes', 'cpf')->ignore($id)],
            // regra obrigatoria do estudio: so atende maior de 18 anos
            'data_nascimento' => ['required', 'date', 'before_or_equal:' . now()->subYears(18)->toDateString()],
            'telefone' => ['required', 'regex:/^\(\d{2}\) \d{4,5}-\d{4}$/'],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('clientes', 'email')->ignore($id)],
            'alergias' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'Informe o nome do cliente.',
            'nome.min' => 'O nome deve ter pelo menos :min letras.',
            'cpf.required' => 'O CPF é obrigatório.',
            'cpf.unique' => 'Já existe um cliente com este CPF.',
            'data_nascimento.required' => 'Informe a data de nascimento.',
            'data_nascimento.date' => 'Data de nascimento inválida.',
            'data_nascimento.before_or_equal' => 'O estúdio só atende maiores de 18 anos.',
            'telefone.required' => 'Informe o telefone/WhatsApp.',
            'telefone.regex' => 'Telefone inválido. Use DDD + número, ex.: (19) 99876-5432.',
            'email.email' => 'Informe um e-mail válido.',
            'email.unique' => 'Este e-mail já está em uso por outro cliente.',
            'alergias.max' => 'O campo de alergias aceita no máximo :max caracteres.',
        ];
    }

    // tira tudo que nao e numero e aplica a mascara (se nao encaixar, devolve como veio)
    private function formatar(string $valor, string $padrao, string $mascara): string
    {
        $numeros = preg_replace('/\D/', '', $valor);

        return preg_match($padrao, $numeros) ? preg_replace($padrao, $mascara, $numeros) : $valor;
    }
}
