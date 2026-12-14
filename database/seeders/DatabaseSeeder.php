<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    // a ordem importa: primeiro quem nao depende de ninguem (chaves estrangeiras)
    public function run(): void
    {
        $this->call([
            UsuarioSeeder::class,
            CatalogoSeeder::class,
            ClienteSeeder::class,
            AgendamentoSeeder::class,
        ]);
    }
}
