<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    // pilar 1: clientes do estudio (entidade principal)
    public function up(): void {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 150);
            $table->string('cpf', 14)->unique(); // salvo no formato 000.000.000-00
            $table->date('data_nascimento');
            $table->string('telefone', 15);
            $table->string('email', 150)->nullable()->unique();
            $table->text('alergias')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('clientes');
    }
};
