<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    // pilar 3: agendamento das sessoes (1:N com cliente)
    public function up(): void {
        Schema::create('agendamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->restrictOnDelete();
            $table->dateTime('inicio');
            $table->dateTime('fim'); // calculado pela duracao dos servicos
            $table->string('status', 12)->default('PENDENTE');
            $table->decimal('valor_total', 10, 2)->default(0);
            $table->decimal('valor_sinal', 10, 2)->default(0); // 30% do total
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('agendamentos');
    }
};
