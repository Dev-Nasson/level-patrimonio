<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalheCompra extends Model {

    // ✅igual à migration: detalhe_compras
    protected $table = 'detalhe_compras';

    protected $fillable = [

        'compra_id',
        'ativo_id',
        'descricao',
        'quantidade',
        'preco_unitario',
        'total',
        'obs',

    ];

    protected $casts = [
        'preco_unitario' => 'decimal:2',
        'total'          => 'decimal:2',
    ];

    public function compra()
    {
        return $this->belongsTo(Compra::class, 'compra_id')->withTrashed();
    }

    public function ativo()
    {
        return $this->belongsTo(Ativo::class, 'ativo_id')->withTrashed();
    }
}
