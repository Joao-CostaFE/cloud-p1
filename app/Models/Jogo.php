<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['estudio_id', 'titulo', 'plataforma', 'genero','data_lancamento', 'preco',  'pontuacao', 'descricao'])]
class Jogo extends Model
{
    protected function casts() : array {
        return [
            'data_lancamento'=>'date',
        ];
        
    }
    public function estudio(): BelongsTo
    {
        return $this->belongsTo(Estudio::class);
    }
}
