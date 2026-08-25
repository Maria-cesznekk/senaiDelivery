<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $fillable= [
        'categotia_id',
            'nome',
            'descricao',
            'preco',
            'caminho_imagem',
            'ativo',
            'destaque'
    ];
    public function categotia(){
        return $this->belongsTo(Categoria::class);
    }
}
