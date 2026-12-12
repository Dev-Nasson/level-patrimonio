<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Racionalizacao extends Model {

    use HasFactory, SoftDeletes;
    protected $table = 'racionalizacaos';

    protected $fillable = [
        'ativo_id',
        'area_id',
        // 'codigo',
        // 'origem',
        'proposta',
        'motivo',
        'estado',
    ];

    public function ativo()
    {
        return $this->belongsTo(Ativo::class, 'ativo_id')->withTrashed();
    }

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id')->withTrashed();
    }
}
