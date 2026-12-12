<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AreaAsPolo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'area_as_polos';

    protected $fillable = ['area_id', 'polo_id', 'status'];

    protected $appends = ['name'];

    public function area()
    {
        return $this->belongsTo(Area::class)->withTrashed();
    }

    public function polo()
    {
        return $this->belongsTo(Polo::class)->withTrashed();
    }

    public function ativos()
    {
        return $this->hasMany(Ativo::class, 'area_id');
    }

    public function getNameAttribute(): ?string
    {
        return $this->area?->name;
    }
}
