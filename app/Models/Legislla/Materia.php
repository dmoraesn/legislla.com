<?php

namespace App\Models\Legislla;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Database\Factories\Legislla\MateriaFactory;

class Materia extends Model
{
    use HasFactory;

    /**
     * Campos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'numero',
        'ano',
        'tipo',
        'autor',
        'categoria',
        'titulo',
        'ementa',
        'problema_identificado',
        'solucao_sugerida',
        'amparo_legal',
        'palavras_chave',
        'distrito',
        'comunidade',
        'status',
        'texto_final',
        'anexos',
    ];

    /**
     * Define explicitamente a factory da model
     * (necessário quando a factory está em um subnamespace)
     */
    protected static function newFactory()
    {
        return MateriaFactory::new();
    }
}
