<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Seeder;

final class ClienteSeeder extends Seeder
{
    public function run(): void
    {
        // uma cliente fixa, facil de achar na busca durante a apresentacao
        Cliente::create([
            'nome' => 'Marina Duarte Albuquerque',
            'cpf' => '529.982.247-25',
            'data_nascimento' => '1998-04-12',
            'telefone' => '(19) 99876-5432',
            'email' => 'marina.duarte@email.com',
            'alergias' => 'Alergia a níquel (usar só joia de titânio).',
        ]);

        Cliente::factory()->count(30)->create();
    }
}
