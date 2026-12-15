<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

// item do catalogo: pode ser SERVICO (sessao) ou PRODUTO (joia, pomada)
final class Item extends Model {
    public const SERVICO = 'SERVICO';
    public const PRODUTO = 'PRODUTO';

    protected $table = 'itens';

    protected $fillable = [
        'categoria_id',
        'nome',
        'descricao',
        'tipo',
        'preco',
        'ativo',
        'duracao_minutos',
        'estoque',
    ];

    protected function casts(): array {
        return [
            'preco' => 'decimal:2',
            'ativo' => 'boolean',
            'duracao_minutos' => 'integer',
            'estoque' => 'integer',
        ];
    }

    public function categoria(): BelongsTo {
        return $this->belongsTo(Categoria::class);
    }

    // N:N com agendamentos pela tabela pivo agendamento_item
    public function agendamentos(): BelongsToMany {
        return $this->belongsToMany(Agendamento::class, 'agendamento_item')
            ->withPivot('quantidade', 'preco_unitario')
            ->withTimestamps();
    }

    public function ehServico(): bool {
        return $this->tipo === self::SERVICO;
    }

    // escopo: so o que esta a venda
    public function scopeAtivos(Builder $query): Builder {
        return $query->where('ativo', true);
    }

    // escopo dos filtros do catalogo (tipo, categoria e busca por nome)
    public function scopeFiltrar(Builder $query, array $filtros): Builder {
        $operador = $query->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
        $busca = trim((string) ($filtros['busca'] ?? ''));

        return $query
            ->when($filtros['tipo'] ?? null, fn (Builder $q, $tipo) => $q->where('tipo', $tipo))
            ->when($filtros['categoria_id'] ?? null, fn (Builder $q, $id) => $q->where('categoria_id', $id))
            ->when($busca !== '', fn (Builder $q) => $q->where('nome', $operador, "%{$busca}%"));
    }
}