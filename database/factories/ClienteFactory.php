<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cliente>
 */
final class ClienteFactory extends Factory
{
    protected $model = Cliente::class;

    // Faker em pt_BR (APP_FAKER_LOCALE) gera nome, cpf e telefone brasileiros
    public function definition(): array
    {
        $alergias = ['Látex', 'Níquel', 'Lidocaína', 'Pomada à base de neomicina', 'Esparadrapo'];

        return [
            'nome' => fake()->firstName() . ' ' . fake()->lastName() . ' ' . fake()->lastName(),
            'cpf' => fake()->unique()->cpf(),
            'data_nascimento' => fake()->dateTimeBetween('-55 years', '-18 years')->format('Y-m-d'),
            'telefone' => '(19) 9' . fake()->numerify('####-####'),
            'email' => fake()->unique()->safeEmail(),
            // 1 em cada 4 clientes tem alguma alergia registrada
            'alergias' => fake()->boolean(25) ? fake()->randomElement($alergias) : null,
        ];
    }
}
