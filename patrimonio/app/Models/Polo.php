<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Polo extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'status'];

    protected static function booted(): void
    {
        static::deleting(function (Polo $polo) {
            if (! $polo->isForceDeleting()) {
                $polo->vinculosArea()->get()->each->delete();
            }
        });
    }

    public function areas()
    {
        return $this->belongsToMany(Area::class, 'area_as_polos')
            ->withPivot(['id', 'status', 'deleted_at'])
            ->wherePivotNull('deleted_at')
            ->withTimestamps();
    }

    public function vinculosArea()
    {
        return $this->hasMany(AreaAsPolo::class);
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
