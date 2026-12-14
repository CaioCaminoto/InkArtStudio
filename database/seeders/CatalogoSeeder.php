<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Item;
use Illuminate\Database\Seeder;

// catalogo real do InkArt Studio: sessoes (servicos) e joias/pomadas (produtos)
final class CatalogoSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->catalogo() as $nomeCategoria => $itens) {
            $categoria = Categoria::create(['nome' => $nomeCategoria]);

            foreach ($itens as [$nome, $descricao, $tipo, $preco, $duracaoOuEstoque]) {
                $categoria->itens()->create([
                    'nome' => $nome,
                    'descricao' => $descricao,
                    'tipo' => $tipo,
                    'preco' => $preco,
                    'duracao_minutos' => $tipo === Item::SERVICO ? $duracaoOuEstoque : null,
                    'estoque' => $tipo === Item::PRODUTO ? $duracaoOuEstoque : null,
                ]);
            }
        }

        // um item inativo, para mostrar o filtro de status
        Item::where('nome', 'Joia Ouro 18k - Argola')->update(['ativo' => false]);
    }

    // [nome, descricao, tipo, preco, duracao em minutos (servico) ou estoque (produto)]
    private function catalogo(): array
    {
        $s = Item::SERVICO;
        $p = Item::PRODUTO;

        return [
            'Tatuagem' => [
                ['Sessão de Tatuagem P', 'Até 7 cm, traço fino ou lettering simples.', $s, 250.00, 60],
                ['Sessão de Tatuagem M', 'De 8 a 15 cm, com sombreamento.', $s, 550.00, 120],
                ['Sessão de Tatuagem G', 'Acima de 15 cm, fechamento ou realismo (por sessão).', $s, 1200.00, 240],
                ['Retoque de Tatuagem', 'Retoque de cor ou traço em tatuagem feita no estúdio.', $s, 120.00, 30],
            ],
            'Piercing' => [
                ['Aplicação de Piercing - Orelha', 'Lóbulo, hélix ou tragus, com agulha estéril.', $s, 80.00, 30],
                ['Aplicação de Piercing - Nariz', 'Narina ou septo, com agulha estéril.', $s, 100.00, 30],
                ['Aplicação de Piercing - Umbigo', 'Aplicação no umbigo com joia curvada.', $s, 120.00, 30],
            ],
            'Joias' => [
                ['Joia Titânio - Argola 8mm', 'Titânio grau implante (ASTM F136), antialérgico.', $p, 65.00, 40],
                ['Joia Titânio - Labret Cristal', 'Labret com cristal, titânio grau implante.', $p, 85.00, 25],
                ['Joia Titânio - Barbell Umbigo', 'Barbell curvado para umbigo, titânio.', $p, 95.00, 15],
                ['Joia Ouro 18k - Argola', 'Argola em ouro 18k para lóbulo.', $p, 320.00, 3],
            ],
            'Cuidados Pós-Procedimento' => [
                ['Pomada Cicatrizante 25g', 'Pomada para os primeiros 15 dias da tatuagem.', $p, 45.00, 60],
                ['Sabonete Neutro Antisséptico', 'Para a limpeza da tatuagem e do piercing.', $p, 30.00, 50],
                ['Spray Salino para Piercing', 'Solução salina estéril para limpeza do piercing.', $p, 38.00, 35],
                ['Película Protetora (rolo)', 'Película para proteger a tatuagem nos primeiros dias.', $p, 55.00, 20],
            ],
        ];
    }
}
