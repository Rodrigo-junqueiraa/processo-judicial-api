<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Processo extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_processo',
        'data_abertura',
        'descricao',
        'cliente',
        'advogado',
        'uf',
    ];

    protected $casts = [
        'data_abertura' => 'date:Y-m-d',
    ];

    /**
     * Um processo tem muitos andamentos.
     * Os andamentos são excluídos em cascata via banco (onDelete cascade na migration).
     */
    public function andamentos()
    {
        return $this->hasMany(Andamento::class)->orderBy('data', 'desc');
    }
}
