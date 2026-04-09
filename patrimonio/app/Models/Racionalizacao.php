<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Racionalizacao extends Model
{
    use HasFactory;
    protected $table = 'racionalizacaos';

    protected $fillable = [
        'ativo_id',
        'area_id',
        'codigo',
        'origem',
        'proposta',
        'motivo',
        'estado',
    ];

    public function ativo()
    {
        return $this->belongsTo(Ativo::class, 'ativo_id');
    }

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }
}
