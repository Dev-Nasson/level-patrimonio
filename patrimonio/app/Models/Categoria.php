<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model {
    use HasFactory;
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

