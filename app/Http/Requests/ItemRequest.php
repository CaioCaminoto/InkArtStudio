<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;

// valida o cadastro e a edicao de item do catalogo
final class ItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // checkbox desmarcado nao vem no form, entao vira false
    protected function prepareForValidation(): void
    {
        $this->merge([
            'ativo' => $this->boolean('ativo'),
            'preco' => str_replace(',', '.', (string) $this->input('preco')),
        ]);
    }

    public function rules(): array
    {
        return [
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'nome' => ['required', 'string', 'min:3', 'max:120'],
            'descricao' => ['required', 'string', 'max:500'],
            'tipo' => ['required', 'in:' . Item::SERVICO . ',' . Item::PRODUTO],
            'preco' => ['required', 'numeric', 'gt:0', 'max:99999'],
            'ativo' => ['boolean'],
            // servico precisa de duracao, produto precisa de estoque
            'duracao_minutos' => ['required_if:tipo,' . Item::SERVICO, 'nullable', 'integer', 'min:15', 'max:600'],
            'estoque' => ['required_if:tipo,' . Item::PRODUTO, 'nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'categoria_id.required' => 'Selecione a categoria.',
            'categoria_id.exists' => 'Categoria inválida.',
            'nome.required' => 'Informe o nome do item.',
            'nome.min' => 'O nome deve ter pelo menos :min letras.',
            'descricao.required' => 'Escreva uma descrição curta do item.',
            'tipo.required' => 'Escolha se é serviço ou produto.',
            'tipo.in' => 'Tipo inválido: use serviço ou produto.',
            'preco.required' => 'Informe o preço.',
            'preco.numeric' => 'O preço deve ser um número.',
            'preco.gt' => 'O preço precisa ser maior que zero.',
            'duracao_minutos.required_if' => 'Serviço precisa da duração estimada (em minutos).',
            'duracao_minutos.min' => 'A duração mínima é de :min minutos.',
            'duracao_minutos.max' => 'A duração máxima é de :max minutos (10 horas).',
            'estoque.required_if' => 'Produto precisa da quantidade em estoque.',
            'estoque.min' => 'O estoque não pode ser negativo.',
        ];
    }

    // limpa o campo que nao combina com o tipo (servico nao tem estoque e vice-versa)
    public function dadosLimpos(): array
    {
        $dados = $this->validated();
        $ehServico = $dados['tipo'] === Item::SERVICO;
        $dados['duracao_minutos'] = $ehServico ? $dados['duracao_minutos'] : null;
        $dados['estoque'] = $ehServico ? null : $dados['estoque'];

        return $dados;
    }
}
