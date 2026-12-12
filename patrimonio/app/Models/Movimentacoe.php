<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Movimentacoe extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'movimentacoes';

    protected $fillable = [
        'ativo_id',
        'user_id',
        'area_origen_id',
        'area_destino_id',
        'data_movimentacao',
        'motivo',
        'status',
    ];

    public function ativo()
    {
        return $this->belongsTo(Ativo::class, 'ativo_id')->withTrashed();
    }

    public function areaOrigem()
    {
        return $this->belongsTo(AreaAsPolo::class, 'area_origen_id')->withTrashed();
    }

    public function areaDestino()
    {
        return $this->belongsTo(AreaAsPolo::class, 'area_destino_id')->withTrashed();
    }

    public function responsavel()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
