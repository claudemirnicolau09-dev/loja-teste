<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $fillable = [
        'nome',
        'preco',
        'estoque',
        'categoria_id',
        'descricao',
        'beneficio',
        'imagem',
        'link_checkout',
        'destaque',
        'ativo',
        'ordem',
    ];

    protected $casts = [
        'preco' => 'decimal:2',
        'ativo' => 'boolean',
        'ordem' => 'integer',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function precoFormatado(): string
    {
        return 'R$ ' . number_format((float) $this->preco, 2, ',', '.');
    }

    public function imagemUrl(): string
    {
        if (!$this->imagem) {
            return asset('img/sem-imagem.svg');
        }

        if (str_starts_with($this->imagem, 'http')) {
            return $this->imagem;
        }

        return asset(ltrim($this->imagem, '/'));
    }
}
