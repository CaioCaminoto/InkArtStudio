<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

// cria o usuario da recepcao com os dados do .env (a senha vira hash pelo cast 'hashed')
final class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $senha = config('inkart.admin_senha');

        if (! $senha) {
            throw new RuntimeException('Defina ADMIN_SENHA no arquivo .env antes de rodar o seed.');
        }

        User::create([
            'name' => config('inkart.admin_nome'),
            'email' => config('inkart.admin_email'),
            'password' => $senha,
        ]);
    }
}
