<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['realizador_id', 'titulo', 'genero', 'ano', 'duracao', 'classificacao', 'sinopse', 'cartaz_url', 'fundo_url', 'adicionado_em'])]
class Filme extends Model
{
    protected function casts(): array
    {
        return ['adicionado_em' => 'date'];
    }

    public function realizador(): BelongsTo
    {
        return $this->belongsTo(Realizador::class);
    }

    public function duracaoFormatada(): string
    {
        return intdiv($this->duracao, 60) . 'h' . str_pad($this->duracao % 60, 2, '0', STR_PAD_LEFT);
    }
}
