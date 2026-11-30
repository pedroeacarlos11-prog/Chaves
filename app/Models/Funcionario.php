<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
    ];

    protected function casts(): array
    {
        return [
            'senha' => 'hashed',
        ];
    }
}
