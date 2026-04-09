<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Area extends Model
{
    use HasFactory;
    protected $fillable = ['polo_id', 'name', 'status'];

    public function polo()
    {
        return $this->belongsTo(Polo::class, 'polo_id');
    }

    public function ativos()
    {
        return $this->hasMany(Ativo::class, 'area_id');
    }
}
