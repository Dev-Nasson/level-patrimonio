<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Categoria extends Model {
    use HasFactory, SoftDeletes;
    // protected $fillable = ['name','status',];
    protected $fillable = ['name', 'status'];

    // Relacionamento
    public function subcategorias()
    {
        return $this->hasMany(Subcategoria::class);
    }

        public function marca()
    {
        return $this->hasMany(Marca::class);
    }

    public function ativos()
    {
        return $this->hasMany(Ativo::class);
    }
}

