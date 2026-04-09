<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Programa extends Model
{
    use HasFactory;
    protected $table = 'programas';

    protected $fillable = [
        'ativo_id',
        'area_id',
        'user_id',
        'tipo_manutencao',
        'prioridade',
        'data_programada',
        'data_proxima',
        'data_conclusao', // ✅ NOVO
        'custo',          // ✅ NOVO
        'frequencia',
        'descricao',
        'status',
    ];

    public function ativo()
    {
        return $this->belongsTo(Ativo::class, 'ativo_id');
    }

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function tecnico()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
