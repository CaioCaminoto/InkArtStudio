<?php

declare(strict_types=1);

namespace App\Exceptions;

use DomainException;

// excecao de dominio (semana 11): regra de negocio do agendamento foi quebrada
final class AgendamentoException extends DomainException {
    // campo do formulario onde a mensagem deve aparecer
    private string $campo;

    public function __construct(string $mensagem, string $campo = 'inicio') {
        parent::__construct($mensagem);
        $this->campo = $campo;
    }

    public function campo(): string {
        return $this->campo;
    }
}
