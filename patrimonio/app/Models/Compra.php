<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Compra extends Model
{
    use HasFactory;
    protected $table = 'compras';

    protected $fillable = [
        'fornecedor_id',
        'data_compra',
        'total_compra',
        'status',
        'obs',
    ];

    // protected $casts = [
    //     'data_compra'  => 'date',
    //     'total_compra' => 'decimal:2',
    // ];

    protected $casts = [
    'data_compra'  => 'date:Y-m-d',
    'total_compra' => 'decimal:2',
];

    public function fornecedor()
    {
        return $this->belongsTo(Fornecedore::class, 'fornecedor_id');
    }

    public function detalhes()
    {
        return $this->hasMany(DetalheCompra::class, 'compra_id');
    }
}
