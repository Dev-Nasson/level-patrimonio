<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Historico extends Model {

    use HasFactory;
    protected $table = 'historicos';

    protected $fillable = [
        'ativo_id',
        'tipo_manutencao',
        'user_id',
        'data_inicio',
        'data_conclusao',
        'custo',
        'descricao_servico',
        'observacoes',
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_conclusao' => 'date',
        'custo' => 'decimal:2',
    ];

    public function ativo()
    {
        return $this->belongsTo(Ativo::class, 'ativo_id')->withTrashed();
    }

    public function tecnico()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
