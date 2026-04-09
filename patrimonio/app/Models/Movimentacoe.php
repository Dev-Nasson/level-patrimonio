<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Movimentacoe extends Model
{
    use HasFactory;
    protected $table = 'movimentacoes';

    protected $fillable = [
        'ativo_id',
        'area_origen_id',
        'area_destino_id',
        'data_movimentacao',
        'motivo',
        'status',
    ];

    public function ativo()
    {
        return $this->belongsTo(Ativo::class, 'ativo_id');
    }

    public function areaOrigem()
    {
        return $this->belongsTo(Area::class, 'area_origen_id');
    }

    public function areaDestino()
    {
        return $this->belongsTo(Area::class, 'area_destino_id');
    }
}
