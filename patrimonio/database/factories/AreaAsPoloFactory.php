<?php

namespace Database\Factories;

use App\Models\Area;
use App\Models\AreaAsPolo;
use App\Models\Polo;
use Illuminate\Database\Eloquent\Factories\Factory;

class AreaAsPoloFactory extends Factory
{
    protected $model = AreaAsPolo::class;

    public function definition(): array
    {
        return [
            'area_id' => Area::factory(),
            'polo_id' => Polo::factory(),
            'status' => 'Active',
        ];
    }
}
