<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Andamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'processo_id',
        'data',
        'descricao',
    ];

    protected $casts = [
        'data' => 'date:Y-m-d',
    ];

    public function processo()
    {
        return $this->belongsTo(Processo::class);
    }
}
