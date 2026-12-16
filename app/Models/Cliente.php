<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Cliente extends Model {
    use HasFactory;

    protected $table = 'clientes';

    protected $fillable = [
        'nome',
        'cpf',
        'data_nascimento',
        'telefone',
        'email',
        'alergias',
    ];

    protected function casts(): array {
        return [
            'data_nascimento' => 'date',
        ];
    }

    // 1:N - um cliente pode ter varios agendamentos
    public function agendamentos(): HasMany {
        return $this->hasMany(Agendamento::class);
    }

    // idade calculada pela data de nascimento
    public function idade(): int {
        return (int) $this->data_nascimento->diffInYears(now());
    }

    // escopo da busca: procura por nome ou cpf
    public function scopeBusca(Builder $query, ?string $termo): Builder {
        $termo = trim((string) $termo);

        if ($termo === '') {
            return $query;
        }

        $operador = $query->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
        $like = "%{$termo}%";
        // so os numeros do que foi digitado: acha o CPF com ou sem ponto e traco
        $numeros = preg_replace('/\D/', '', $termo);

        return $query->where(function (Builder $q) use ($operador, $like, $numeros) {
            $q->where('nome', $operador, $like)
                ->orWhere('cpf', 'like', $like);

            if ($numeros !== '') {
                $q->orWhereRaw("replace(replace(cpf, '.', ''), '-', '') like ?", ["%{$numeros}%"]);
            }
        });
    }
}