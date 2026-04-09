<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Marca extends Model{
       use HasFactory;
    protected $fillable = ['name', 'status','categoria_id'];

    // Relacionamento
    public function modelo()
    {
        return $this->hasMany(Modelo::class);
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class,'categoria_id');
    }


}
