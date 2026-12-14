<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    // pilar 2: catalogo de servicos (sessoes) e produtos (joias, pomadas)
    public function up(): void {
        Schema::create('itens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias')->restrictOnDelete();
            $table->string('nome', 120);
            $table->text('descricao');
            $table->string('tipo', 10); // SERVICO ou PRODUTO
            $table->decimal('preco', 10, 2);
            $table->boolean('ativo')->default(true);
            $table->unsignedInteger('duracao_minutos')->nullable(); // so servico
            $table->unsignedInteger('estoque')->nullable(); // so produto
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('itens');
    }
};
