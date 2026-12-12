<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Compra extends Model
{
    use HasFactory, SoftDeletes;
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
        return $this->belongsTo(Fornecedore::class, 'fornecedor_id')->withTrashed();
    }

    public function detalhes()
    {
        return $this->hasMany(DetalheCompra::class, 'compra_id');
    }
}
