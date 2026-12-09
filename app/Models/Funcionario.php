<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Funcionario extends Model
{
    protected $table = 'funcionario';

    protected $hidden = [
        'senha',
    ];

    protected $fillable = [
        'nome',
        'email',
        'cargo',
        'senha',
        'cpf',
        'data_de_nascimento',
        'usuario',
        'imagem',
    ];

    protected function casts(): array
    {
        return [
            'senha' => 'hashed',
        ];
    }

    public function emprestimos(): HasMany
    {
        return $this->hasMany(Emprestimo::class);
    }
}
