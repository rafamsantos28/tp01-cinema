<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('realizadores')]
#[Fillable(['nome', 'slug', 'nacionalidade', 'ano_nascimento', 'biografia'])]
class Realizador extends Model
{
    public function filmes(): HasMany
    {
        return $this->hasMany(Filme::class);
    }
}
