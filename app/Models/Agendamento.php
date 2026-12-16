<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

final class Agendamento extends Model {
    public const PENDENTE = 'PENDENTE';
    public const CONFIRMADO = 'CONFIRMADO';
    public const CONCLUIDO = 'CONCLUIDO';
    public const CANCELADO = 'CANCELADO';

    public const STATUS = [self::PENDENTE, self::CONFIRMADO, self::CONCLUIDO, self::CANCELADO];

    protected $table = 'agendamentos';

    protected $fillable = [
        'cliente_id',
        'inicio',
        'fim',
        'status',
        'valor_total',
        'valor_sinal',
        'observacoes',
    ];

    protected function casts(): array {
        return [
            'inicio' => 'datetime',
            'fim' => 'datetime',
            'valor_total' => 'decimal:2',
            'valor_sinal' => 'decimal:2',
        ];
    }

    public function cliente(): BelongsTo {
        return $this->belongsTo(Cliente::class);
    }

    // N:N com itens, trazendo quantidade e preco da tabela pivo
    public function itens(): BelongsToMany {
        return $this->belongsToMany(Item::class, 'agendamento_item')
            ->withPivot('quantidade', 'preco_unitario')
            ->withTimestamps();
    }

    // concluido e cancelado sao status finais (nao mudam mais)
    public function estaFinalizado(): bool {
        return in_array($this->status, [self::CONCLUIDO, self::CANCELADO], true);
    }

    // escopo: agendamentos que ocupam a agenda (cancelado libera o horario)
    public function scopeAtivos(Builder $query): Builder {
        return $query->where('status', '!=', self::CANCELADO);
    }

    // escopo: quem bate com o horario [inicio, fim)
    public function scopeNoIntervalo(Builder $query, $inicio, $fim): Builder {
        return $query->where('inicio', '<', $fim)->where('fim', '>', $inicio);
    }

    // escopo: ordem da agenda -> de hoje em diante primeiro (mais perto no topo),
    // depois as que ja passaram (mais recente primeiro)
    public function scopeOrdemDaAgenda(Builder $query): Builder {
        $hoje = now()->startOfDay();

        return $query->orderByRaw('case when inicio >= ? then 0 else 1 end', [$hoje])
            ->orderByRaw('case when inicio >= ? then inicio end asc', [$hoje])
            ->orderByDesc('inicio');
    }
}
