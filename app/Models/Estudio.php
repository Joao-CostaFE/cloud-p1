<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nome', 'pais', 'slug', 'ano_fundacao'])]
class Estudio extends Model
{
    public function jogos(): HasMany
    {
        return $this->hasMany(Jogo::class);
    }
}
