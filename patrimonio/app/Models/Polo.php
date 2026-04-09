<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Polo extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'status'];

    public function areas(){
        
        return $this->hasMany(Area::class, 'polo_id');
    }

    public function subcategorias()
    {
        return $this->hasMany(Subcategoria::class);
    }

    public function marca()
    {
        return $this->hasMany(Marca::class);
    }
}
