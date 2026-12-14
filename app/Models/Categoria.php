<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Categoria extends Model {
    protected $table = 'categorias';

    protected $fillable = ['nome'];

    // 1:N - uma categoria agrupa varios itens do catalogo
    public function itens(): HasMany {
        return $this->hasMany(Item::class);
    }
}
