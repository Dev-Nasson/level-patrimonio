<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Area extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['name', 'status'];

    protected static function booted(): void
    {
        static::deleting(function (Area $area) {
            if (! $area->isForceDeleting()) {
                $area->vinculosPolo()->get()->each->delete();
            }
        });
    }

    public function polos()
    {
        return $this->belongsToMany(Polo::class, 'area_as_polos')
            ->withPivot(['id', 'status', 'deleted_at'])
            ->wherePivotNull('deleted_at')
            ->withTimestamps();
    }

    public function vinculosPolo()
    {
        return $this->hasMany(AreaAsPolo::class);
    }
}
